<html>
<head>
Testing
</head>

<body>
<h1>This works !< /h1>I
<?php
    require '/var/www/vendor/autoload.php';

    $connection = new MongoDB\Client("mongodb://root:mongopwd@mongo:27017");

    $db = $connection->classExample;

    $collection = $db->users;

if(isset($_REQUEST ['name'])){
    $doc = ['name' => $_REQUEST ['name' ], 'age' => $_REQUEST ['age']] ;
    $collection->insertOne($doc) ;
}
echo "<h2>All users</h2>";
//$records = $collection->find( ['age' => ['$gt' => '10'] ] );
$records = $collection->find( );
foreach($records as $user) {
    echo '<p>' . $user['name'] . " " . $user['age' ] . '</p>' ;
}
echo "Got here!";
?>

<h2>Insert a new person</h2>
<form>
    Name:<input type='text' name='name'><br>
    Age:<input type=' text' name=' age'><br>
    <input type='submit'>
</form>
</body>
</html>