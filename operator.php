<html><head><title>PHP Operator</title></head>

<body>
    <center>
        <?php
    // Types of Operator

        // 1) Arithmetic Operator --> +,-,*,**,%./
            // echo(10+10)."<br>";
            // echo(10-10)."<br>";
            // echo(10/5)."<br>";
            // echo(10%10)."<br>";
            // echo(10**10)."<br>";
            // echo(10*10)."<br>";

        // 2) Relational operator --> >,<,<=,=>, == != , ===, !==, <>

            // $a = 100; // int
            // $b = "100"; // string

            // echo($a==$b);
            // echo($a===$b);

        // 3) increment and decrement operator --> ++a, a++. --a, a--

            // $a = 5;
            // $b = ++$a;
            // $c = $b--;
            // $a = ++$b;
            // $d = $a + ++$a + $a++;

            // echo "A is ".$a."<br>";
            // echo "B is ".$b;
            // echo "C is ".$c;
            // echo "D is ".$d;

        // 4) Logical Operator  --> &&(and), ||(or),!(not)

            // $a = 10;
            // $b = 20;

            // if($a>5 && $b > 100){
            //     echo "Hello";
            // }
            // else{
            //     echo "bye";
            // }

        // 5) String Operator --> . , .=

            // $a = 100;
            // echo "Value is :".$a;

                //   And
            
            // $a = 100;
            // $str = "Value is : ";
            // $str.=$a; // $str = $str + $a    . is always perform concatenations
            // echo $str;

        // 6) Conditional assignment Operator --> ? :

            // $a = 100;
            // $b = 500;
            // $str = $a > $b ? "A is greater than B":"B is greater than A";

            // echo $str;

                // and
            
            // $str = 1000?"Hello":"Bye";
            // echo $str;
            


    ?>
    </center>
</body>
