class Solution {
    private function bubbleSort(&$arr) {
        $n = count($arr);
        for ($i = 0; $i < $n - 1; $i++) {
            for ($j = 0; $j < $n - $i - 1; $j++) {
                if ($arr[$j] > $arr[$j + 1]) {
                    $tmp = $arr[$j];
                    $arr[$j] = $arr[$j + 1];
                    $arr[$j + 1] = $tmp;
                }
            }
        }
    }

    /**
     * @param Integer[] $heights
     * @return Integer
     */
    public function heightChecker($heights) {
        $expected = $heights;
        $this->bubbleSort($expected);

        $count = 0;
        for ($i = 0; $i < count($heights); $i++) {
            if ($heights[$i] != $expected[$i]) {
                $count++;
            }
        }

        return $count;
    }
}