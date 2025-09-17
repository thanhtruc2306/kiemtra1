//Câu 8
<?php
function giaiPTBac2($a, $b, $c) {
    if ($a == 0) {
        if ($b == 0) {
            return $c == 0 ? "Phương trình có vô số nghiệm" : "Phương trình vô nghiệm";
        } else {
            return "Phương trình bậc nhất, nghiệm x = " . (-$c / $b);
        }
    }

    $delta = $b * $b - 4 * $a * $c;

    if ($delta < 0) {
        return "Phương trình vô nghiệm";
    } elseif ($delta == 0) {
        $x = -$b / (2 * $a);
        return "Phương trình có nghiệm kép x1 = x2 = $x";
    } else {
        $x1 = (-$b + sqrt($delta)) / (2 * $a);
        $x2 = (-$b - sqrt($delta)) / (2 * $a);
        return "Phương trình có 2 nghiệm phân biệt: x1 = $x1 , x2 = $x2";
    }
}

echo giaiPTBac2(1, -3, 2);  // PT: x^2 - 3x + 2 = 0 => nghiệm x1 = 2, x2 = 1
?>


//Câu 9
<?php
function veHCN($dong, $cot) {
    for ($i = 1; $i <= $dong; $i++) {
        for ($j = 1; $j <= $cot; $j++) {
            if ($i == 1 || $i == $dong || $j == 1 || $j == $cot) {
                echo "* ";
            } else {
                echo "  "; 
            }
        }
        echo "<br>"; 
    }
}

veHCN(5, 7);
?>


//Câu 10
<?php
function tinhTBC($arr) {
    if (count($arr) == 0) return 0;

    return array_sum($arr) / count($arr);
}

echo tinhTBC([1, 2, 3, 4, 5]);
?>
