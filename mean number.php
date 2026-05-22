<!DOCTYPE html>
<!--A page that finds the mean of up to ten numbers-->
<?php 
    //$n1, $n2, $n3, $n4, $n5, $n6, $n7, $n8, $n9, $n10 = 0;
?>
<html>
    <head>
        <meta charset="UTF-8">
        <?php
            $count = 0;
            $n1 = $_GET['n1'] ?? 0;
            $n2 = $_GET['n2'] ?? 0;
            $n3 = $_GET['n3'] ?? 0;
            $n4 = $_GET['n4'] ?? 0;
            $n5 = $_GET['n5'] ?? 0;
            $n6 = $_GET['n6'] ?? 0;
            $n7 = $_GET['n7'] ?? 0;
            $n8 = $_GET['n8'] ?? 0;
            $n9 = $_GET['n9'] ?? 0;
            $n10 = $_GET['n10'] ?? 0;
            $ar = [$n1, $n2, $n3, $n4, $n5, $n6, $n7, $n8, $n9, $n10];
            $sum = 0; 
            $a = 0;
            for ($i = 0; $i<10; $i++)
                if (!empty($ar[$i])) {
                    $sum+=$ar[$i];
                    $count++;
                }
        ?>
    </head>
    <body>
        <form method=GET action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <div>
            <label for="Number 1:">Number 1:</label>
            <input type="text" name="n1">
            <nl>
            <label for="Number 2:">Number 2:</label>
            <input type="text" name="n2">
            <label for="Number 3:">Number 3:</label>
            <input type="text" name="n3">
            <label for="Number 4:">Number 4:</label>
            <input type="text" name="n4">
            <label for="Number 5:">Number 5:</label>
            <input type="text" name="n5">
            <label for="Number 6:">Number 6:</label>
            <input type="text" name="n6">
            <label for="Number 7:">Number 7:</label>
            <input type="text" name="n7">
            <label for="Number 8:">Number 8:</label>
            <input type="text" name="n8">
            <label for="Number 9:">Number 9:</label>
            <input type="text" name="n9">
            <label for="Number 10:">Number 10:</label>
            <input type="text" name="n10">
        </div>
        <div>
            <input type="submit" value="submit" name="submit">
        </div>
        <div>
        <?php
            if ($count>0) {
                echo 'The mean of the ' . $count . ' numbers you provided, is: ' . $sum/$count;     
            }
        ?>   
    </body>
</html>




