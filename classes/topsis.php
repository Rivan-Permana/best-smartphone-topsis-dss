<?php
/**
 * TOPSIS (Technique for Order Preference by Similarity to Ideal Solution) Class
 * Implementation based on research paper methodology
 */

require_once __DIR__ . '/../config/database.php';

class TOPSIS {
    private $db;
    private $alternatives = [];
    private $criteria = [];
    private $ratings = [];
    private $normalized = [];
    private $weighted = [];
    private $idealPositive = [];
    private $idealNegative = [];
    private $results = [];

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Load data from database
     */
    private function loadData() {
        // Load alternatives
        $this->alternatives = $this->db->fetchAll(
            "SELECT * FROM alternatives ORDER BY code"
        );

        // Load criteria
        $this->criteria = $this->db->fetchAll(
            "SELECT * FROM criteria ORDER BY code"
        );

        // Load ratings
        $ratingsData = $this->db->fetchAll(
            "SELECT r.*, a.code as alt_code, c.code as crit_code
             FROM ratings r
             JOIN alternatives a ON r.alternative_id = a.id
             JOIN criteria c ON r.criteria_id = c.id
             ORDER BY a.code, c.code"
        );

        // Organize ratings by alternative and criteria
        foreach ($ratingsData as $rating) {
            $this->ratings[$rating['alternative_id']][$rating['criteria_id']] = $rating['value'];
        }
    }

    /**
     * Step 1: Create normalized decision matrix using Euclidean method
     */
    private function normalize() {
        $this->normalized = [];

        // Calculate sum of squares for each criterion
        $sumSquares = [];
        foreach ($this->criteria as $criterion) {
            $sumSquares[$criterion['id']] = 0;
            foreach ($this->alternatives as $alternative) {
                $value = $this->ratings[$alternative['id']][$criterion['id']] ?? 0;
                $sumSquares[$criterion['id']] += pow($value, 2);
            }
        }

        // Normalize each value
        foreach ($this->alternatives as $alternative) {
            foreach ($this->criteria as $criterion) {
                $value = $this->ratings[$alternative['id']][$criterion['id']] ?? 0;
                $sqrtSum = sqrt($sumSquares[$criterion['id']]);
                $this->normalized[$alternative['id']][$criterion['id']] =
                    $sqrtSum > 0 ? $value / $sqrtSum : 0;
            }
        }
    }

    /**
     * Step 2: Create weighted normalized decision matrix
     */
    private function weightNormalized() {
        $this->weighted = [];

        foreach ($this->alternatives as $alternative) {
            foreach ($this->criteria as $criterion) {
                $normalized = $this->normalized[$alternative['id']][$criterion['id']] ?? 0;
                $this->weighted[$alternative['id']][$criterion['id']] =
                    $normalized * $criterion['weight'];
            }
        }
    }

    /**
     * Step 3: Determine ideal positive and negative solutions
     */
    private function determineIdealSolutions() {
        foreach ($this->criteria as $criterion) {
            $values = [];
            foreach ($this->alternatives as $alternative) {
                $values[] = $this->weighted[$alternative['id']][$criterion['id']];
            }

            if ($criterion['type'] === 'benefit') {
                $this->idealPositive[$criterion['id']] = max($values);
                $this->idealNegative[$criterion['id']] = min($values);
            } else { // cost
                $this->idealPositive[$criterion['id']] = min($values);
                $this->idealNegative[$criterion['id']] = max($values);
            }
        }
    }

    /**
     * Step 4: Calculate distance from ideal positive and negative
     */
    private function calculateDistances() {
        foreach ($this->alternatives as $alternative) {
            $distancePositive = 0;
            $distanceNegative = 0;

            foreach ($this->criteria as $criterion) {
                $value = $this->weighted[$alternative['id']][$criterion['id']];

                // Distance to ideal positive
                $distancePositive += pow($value - $this->idealPositive[$criterion['id']], 2);

                // Distance to ideal negative
                $distanceNegative += pow($value - $this->idealNegative[$criterion['id']], 2);
            }

            $this->results[$alternative['id']] = [
                'alternative_id' => $alternative['id'],
                'alternative_code' => $alternative['code'],
                'alternative_name' => $alternative['name'],
                'positive_distance' => sqrt($distancePositive),
                'negative_distance' => sqrt($distanceNegative),
                'preference_value' => 0
            ];
        }
    }

    /**
     * Step 5: Calculate preference value and ranking
     */
    private function calculatePreference() {
        foreach ($this->results as $altId => &$result) {
            $di_plus = $result['positive_distance'];
            $di_minus = $result['negative_distance'];

            if (($di_plus + $di_minus) > 0) {
                $result['preference_value'] = $di_minus / ($di_plus + $di_minus);
            } else {
                $result['preference_value'] = 0;
            }
        }

        // Sort by preference value (descending)
        usort($this->results, function($a, $b) {
            return $b['preference_value'] <=> $a['preference_value'];
        });

        // Assign ranking
        $rank = 1;
        foreach ($this->results as &$result) {
            $result['ranking'] = $rank++;
        }
    }

    /**
     * Save calculation results to database
     */
    private function saveResults() {
        // Clear previous results
        $this->db->execute("DELETE FROM calculation_results");

        // Insert new results
        foreach ($this->results as $result) {
            $this->db->execute(
                "INSERT INTO calculation_results
                 (alternative_id, positive_distance, negative_distance, preference_value, ranking)
                 VALUES (?, ?, ?, ?, ?)",
                [
                    $result['alternative_id'],
                    $result['positive_distance'],
                    $result['negative_distance'],
                    $result['preference_value'],
                    $result['ranking']
                ]
            );
        }
    }

    /**
     * Main calculation method - Execute all TOPSIS steps
     */
    public function calculate() {
        try {
            $this->loadData();

            if (empty($this->alternatives) || empty($this->criteria) || empty($this->ratings)) {
                throw new Exception('Insufficient data for calculation');
            }

            $this->normalize();
            $this->weightNormalized();
            $this->determineIdealSolutions();
            $this->calculateDistances();
            $this->calculatePreference();
            $this->saveResults();

            return [
                'success' => true,
                'message' => 'Calculation completed successfully',
                'results' => $this->results
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Get calculation results
     */
    public function getResults() {
        $results = $this->db->fetchAll(
            "SELECT cr.*, a.code, a.name, a.description
             FROM calculation_results cr
             JOIN alternatives a ON cr.alternative_id = a.id
             ORDER BY cr.ranking"
        );
        return $results;
    }

    /**
     * Get detailed calculation steps for display
     */
    public function getCalculationDetails() {
        $this->loadData();
        $this->normalize();
        $this->weightNormalized();
        $this->determineIdealSolutions();

        return [
            'alternatives' => $this->alternatives,
            'criteria' => $this->criteria,
            'ratings' => $this->ratings,
            'normalized' => $this->normalized,
            'weighted' => $this->weighted,
            'idealPositive' => $this->idealPositive,
            'idealNegative' => $this->idealNegative
        ];
    }
}
