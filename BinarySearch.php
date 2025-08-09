class Solution {
    /**
     * @param Integer[] $nums
     * @param Integer $target
     * @return Integer
     */
    function search($nums, $target) {
        $izq = 0;
        $der = count($nums) - 1;

        while ($izq <= $der) {
            $medio = intdiv($izq + $der, 2); // intdiv evita decimales
            if ($nums[$medio] == $target) {
                return $medio;
            } elseif ($nums[$medio] < $target) {
                $izq = $medio + 1;
            } else {
                $der = $medio - 1;
            }
        }

        return -1; // No encontrado
    }
}
