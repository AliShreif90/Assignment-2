<?php
$numbers = range(1, 50); /* Bulding an array that contains these numbers*/
$evenNumbers = "Even Numbers: "; /* Using foreach loop to build an array
of even numbers */

foreach ($numbers as $num) {
    if ($num % 2 == 0) {
        $evenNumbers .= $num . " - ";
    }
}
/* == is to check if the number is even, and if the number is even we add
a dash or trailing seperator between the numbers. ex: 2-4-6 etc..
- Remove the last " - " (3 characters) so the final number has no trailing
 separator and thus the group of even numbers will be closed with a bracket */
$evenNumbers = substr($evenNumbers, 0, -3);


/* 2) FORM USING HEREDOC (Bootstrap + accessibility)
Label for="emailAddress" is the accessibility element where it connects
the label to the input
- form-control gives Bootstrap styling */
$form = <<<FORM
<form>
    <div class="mb-3">
        <label for="emailAddress" class="form-label">Email address</label>
        <input
            type="email"
            class="form-control"
            id="emailAddress"
            aria-describedby="emailHelp"
            placeholder="name@example.com"
        >
    </div>

    <div class="mb-3">
        <label for="exampleTextarea" class="form-label">Example textarea</label>
        <textarea
            class="form-control"
            id="exampleTextarea"
            rows="4"
        ></textarea>
    </div>
</form>
FORM;


/* 3) TABLE FUNCTION (rows x columns) WITH BOOTSTRAP BORDERS */
function createTable($rows, $columns) {
    $table = '<table class="table table-bordered">';

    for ($r = 1; $r <= $rows; $r++) {
        $table .= "<tr>";

        for ($c = 1; $c <= $columns; $c++) {
            $table .= "<td>Row {$r}, Col {$c}</td>";
        }

        $table .= "</tr>";
    }

    $table .= "</table>";
    return $table;
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>PHP Assignment</title>
</head>

<body class="container">
    <?php
        echo $evenNumbers;
        echo $form;
        echo createTable(8, 6);
    ?>
</body>
</html>

<!--
1- In general, PHP files are all processed from top to bottom on the server.
Inside the php opening sign, everything will be first executed and what is
outside the closing php sign will be sent to the browser as HTML.
Hence, PHP is placed above HTML doctype to ensure that all variables are built
before execution begins. Another reason is based on the design where
the my HTML section will appear cleaner and thus printing the content in a
clear way. 
In terms of execution flow, generating all PHP variables before any HTML
ouput creates a simple pattern which start with preparing the data first and
then outputting the page (HTML structure and echo). In other words, this step
make everything easily ready to print when the browser receives the HTML, and
also it avoids any issues related to PHP actions that might occur before the
the output as redirects because we haven't started sending HTML yet.

2- We can use the same example here but change the scenario from displaying
even numbers to display those that are divisible by 7. From 0 to 50, which
numbers are divisible by 7? Looping through all the values by using a condition
as the one I used in the code. The condition I can use is if  ($num % 7 ==0)
to filter the matching numbers and appending them to a string seperated by
seperators (-). Thus, the numbers are 7, 14, 21, 28, 35, and 42

3- There are 4 main benefits for using Heredoc for for embedding large blocks
of HTML or other text within PHP strings. First, heredoc lets us write HTML
inside PHP exactly the same way we would write it in a normal HTML file
(proper indentation, spacing, and line breaks). A second benefit is related
to how the code is read. When we want to create a string in PHP, we use double
quotes. The problem is that PHP, in this case, assumes that the string ends 
at the next double quote it finds before form-control. Thus, we get a syntax 
error. The solution for this is to use a backslash \ instead of quotes. With
using Heredoc, we don't need to escape quotes and hence no syntax errors will be
found.

4- In the function I used there are two type of loops: Outer and Inner. The
first runs once per row and each time it runs, a new <tr> ... </tr> row is 
created. The latter runs once per column inside the row and in each time it runs,
one <td>...</td> cell is added. The .= operator appends to the existing string.
Thus, $table is gradually built into one complete HTML  string representing
the enitre table by: $table starts with the opening tag <table...> and each loop
appends more HTML: adding <tr>, adding multiple <td> cells, and closing </tr>.
All these steps end up with appending the table </table> 

5- Returning the table string rather than echoing directly inside the function
has great benefits. First, it makes the function more reusable in a way that
we can echo it directly, store it, or combine it with other HTML before outputting.
Second, it makes the function more flexible. In other words, it helps me display
the function whenever and wherever I want, and wrap it in cards for example
without changing the function. The third benefit is that it makes it easier to
test the function. By retutning the string, I can test the output by checking
whether the string contains expected HTML. Finally, responsibilities are
seperated which means that each part of the code has one clear job and these
jobs aren't mixed together. 
-->

