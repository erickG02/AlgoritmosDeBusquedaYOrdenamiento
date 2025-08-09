
class Solution {
    /**
     * @param Integer $n
     * @return Boolean
     */
    function isHappy($n) {
        $vistos = []; // para evitar ciclos

        while ($n != 1) {
            if (isset($vistos[$n])) {
                return false; // ciclo detectado
            }
            $vistos[$n] = true;
            $n = $this->sumaCuadradosDigitos($n);
        }

        return true;
    }

    private function sumaCuadradosDigitos($num) {
        $suma = 0;
        while ($num > 0) {
            $digito = $num % 10;
            $suma += $digito * $digito;
            $num = intdiv($num, 10);
        }
        return $suma;
    }
}
