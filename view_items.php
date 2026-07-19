<?php
include("includes/connection.php");
include("includes/header.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Items</title>

    <style>

    body{
        font-family:Arial;
        background:#f4f6f9;
    }

    h2{
        text-align:center;
        margin:30px;
        color:#0d6efd;
    }

    .container{
        width:95%;
        margin:auto;
    }

    .items{
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
        gap:25px;
        margin-bottom:40px;
    }

    .card{
        background:#fff;
        border-radius:12px;
        box-shadow:0 5px 15px rgba(0,0,0,.15);
        overflow:hidden;
        transition:.3s;
    }

    .card:hover{
        transform:translateY(-8px);
    }

    .card img{
        width:100%;
        height:220px;
        object-fit:cover;
    }

    .card-body{
        padding:15px;
    }

    .card h3{
        margin-bottom:10px;
        color:#0d6efd;
    }

    .card p{
        color:#555;
        line-height:1.6;
    }

    .btn{
        display:inline-block;
        margin-top:15px;
        background:#0d6efd;
        color:white;
        padding:10px 20px;
        text-decoration:none;
        border-radius:6px;
    }

    .btn:hover{
        background:#084298;
    }

    .empty{
        text-align:center;
        font-size:20px;
        color:red;
        margin:50px;
    }

    </style>

</head>

<body>

<div class="container">

<?php

if(isset($_GET['category']))
{
    $category=mysqli_real_escape_string($conn,$_GET['category']);

    echo "<h2>".$category." Items</h2>";

    $sql="SELECT items.*
          FROM items
          INNER JOIN categories
          ON items.category_id=categories.id
          WHERE categories.category_name='$category'";
}
else
{
    echo "<h2>All Shared Items</h2>";

    $sql="SELECT * FROM items";
}

$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0)
{
?>

<div class="items">

<?php

while($row=mysqli_fetch_assoc($result))
{
?>

<div class="card">

<img src="images/<?php echo $row['image']; ?>" alt="Item">

<div class="card-body">

<h3><?php echo $row['item_name']; ?></h3>

<p><?php echo $row['description']; ?></p>

<a class="btn"
href="borrow_item.php?id=<?php echo $row['id']; ?>">
Borrow Item
</a>

</div>

</div>

<?php
}
?>

</div>

<?php
}
else
{
    echo "<div class='empty'>No items found in this category.</div>";
}
?>

</div>

</body>
</html>

<?php
include("includes/footer.php");
?>