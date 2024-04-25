<?php include("partials-front/menu.php");?>
<style>
body {
            
            margin: 0;
            padding: 0;
            background-color: #dfe4ea;
            
        }
           header {
            background-color: #333;
            color: #fff;
            text-align: center;
            padding: 20px;
            font-family: 'Open Sans', sans-serif;
        }
        
        header h1 {
            margin: 0;
        }

        header p {
            margin: 10px 0;
            font-family: 'Open Sans', sans-serif;
        }

        section {
            margin: 20px;
            text-align: center;
            font-family: 'Open Sans', sans-serif;
        }

           h2 {
            color: #333;
            border-bottom: 2px solid #333;
            padding-bottom: 5px;
            text-align: center;
            font-family: 'Open Sans', sans-serif;
        }
        .image-gallery{
         border-radius: 5%;
         
         display: block;
         margin-left: auto;
          margin-right: auto;
         width: 25%;
  
        
        }
        .clearfix {
            clear: both;
            float: none;
        }
        
        .img-responsive {
            width: 100%;
           
        }
        a {
            color: #2f3542;
            text-decoration: none;
        }

        a:hover {
            color: #747d8c;
        }
           .image-gallery:hover{
              transform: scale(1.05);
              opacity: 1.0;
         }
.text-right {
            text-align: right;
        }
  /* CSSS for navbar section */

           .logo {
            width: 10%;
            float: left;
           }

        .menu {
            line-height: 60px;
        }

        .menu ul {
            list-style-type: none;
        }

        .menu ul li {
            display: inline;
            padding: 1%;
            font-weight: bold;
        }
        
        .text-center {
            text-align: center;
        }

            /* CSS for Social */
                  .social ul{
                   list-style-type: none;
                }
                  .social ul li{
                   display: inline;
                   padding: 1%;
                }

            .About-description{
               
               background-color: #ced6e0;
               font-family: 'Open Sans', sans-serif;
               float: center;
               width: 100%;
               margin: 1%;
               height: 500px;
               border-radius: 10px;
             display: flex;
             flex-direction: column;
            align-items: center;
              justify-content: space-between;
           }
           .container {
            width: 80%;
            margin: 0 auto;
            padding: 1%;
            
            
        }
        
        div.gallery {
  border: 1px solid #ccc;
}

div.gallery:hover {
  border: 1px solid #777;
}

div.gallery img {
  width: 100%;
  height: auto;
}

div.desc {
  padding: 15px;
  text-align: center;
  font-size: large;
}

* {
  box-sizing: border-box;
}

.responsive {
  padding: 0 6px;
  float: left;
  width: 24.99999%;
}

@media only screen and (max-width: 700px) {
  .responsive {
    width: 49.99999%;
    margin: 6px 0;
  }
}

@media only screen and (max-width: 500px) {
  .responsive {
    width: 100%;
  }
}

.clearfix:after {
  content: "";
  display: table;
  clear: both;
}
.contact_sec{
  display: flex;
  align-items: center;
  justify-content: space-around;
}
iframe{
  border-radius: 8px;
}

</style>
    <!-- fOOD sEARCH Section Starts Here -->
    <section class="food-search text-center">
        <div class="container">
            
            <form action="<?php echo SITEURL;?>food-search.php" method="POST">
                <input type="search" name="search" placeholder="Search for Food.." required>
                <input type="submit" name="submit" value="Search" class="btn btn-primary">
            </form>

        </div>
    </section>
    <!-- fOOD sEARCH Section Ends Here -->

<?php
    if(isset($_SESSION['order'])) {
            echo $_SESSION['order'];
            unset($_SESSION['order']);
        }
        if(isset($_SESSION['Login'])) {
            echo $_SESSION['Login'];
            unset($_SESSION['Login']);
        }
        if(isset($_SESSION['Reg'])) {
            echo $_SESSION['Reg'];
            unset($_SESSION['Reg']);
        }
        if(isset($_SESSION['feedback'])) {
            echo $_SESSION['feedback'];
            unset($_SESSION['feedback']);
        }

        if(isset($_SESSION['reserv'])) {
            echo $_SESSION['reserv'];
            unset($_SESSION['reserv']);
        }

        //if(isset($_SESSION['connect'])) {
            //echo $_SESSION['connect'];
            //unset($_SESSION['connect']);
        //}
        ?>
       


    <!-- CAtegories Section Starts Here -->
    <section class="categories">
        <div class="container">
            <h2 class="text-center">Explore Foods</h2>

<?php 
//create sql query to display categories from datbase
$sql = "SELECT * FROM category  WHERE active= 'Yes' AND featured = 'Yes'LIMIT 3";
//excute the query
$res = mysqli_query($conn, $sql);

$count=mysqli_num_rows($res);


if($count> 0){

//category available
while($row=mysqli_fetch_assoc($res))
{

    //get the data from rows

    $id=$row['id'];
    $categoryname=$row['categoryname'];
    $image_name=$row['image_name'];

      ?>
             <a href="<?php echo SITEURL;?>category-foods.php?id=<?php echo $id ?>">
            <div class="box-3 float-container">
                <?php 
                //cheack weather the image is availabe or not
                 if($image_name=="")
                 {
                   //display image
                   echo "<div class='error'>Image not availabe </div>";

                 }
                 else{

                    //iamage is availabe
                    ?>
                    <img src="<?php echo SITEURL;?>images/category/<?php echo $image_name;?> " alt="Pizza" class="img-responsive img-curve">
                    <?php
                 }
                 
                 ?>
                
                <h3 class="float-text text-white"><?php echo $categoryname;?> </h3>
            </div>
            </a>

    <?php
    
   
}

}

else{

    //category not availabe
    echo "<div class='error'>Category  not Add </div>";
}
?>

            <div class="clearfix"></div>
        </div>
    </section>
    <!-- Categories Section Ends Here -->

    <!-- fOOD MEnu Section Starts Here -->
    <section class="food-menu">
        <div class="container">
            <h2 class="text-center">Food Menu</h2>

<?php 

//create sql query to display categories from datbase
$sql2 = "SELECT * FROM menus  WHERE active='Yes' AND  featured='Yes' LIMIT 6 ";
//excute the query
$res2 = mysqli_query($conn, $sql2);

if ($res2 === false) {
    // Handle the error, for example by displaying an error message
    die("Error in query: " . mysqli_error($conn));
}
$count2=mysqli_num_rows($res2);


if($count2> 0){

//food available
while($row=mysqli_fetch_assoc($res2))
{

    //get the data from rows

    $id=$row['menu_id'];
    $item_name=$row['item_name'];
    $cuisine_type=$row['cuisine_type'];
    $description=$row['description'];
    $price=$row['price'];
    $image_name=$row['image_name'];

    ?>
               <div class="food-menu-box">
                <div class="food-menu-img">

                
                <?php 
                //cheack weather the image is availabe or not
                 if($image_name=="")
                 {
                   //image not availabe
                   echo "<div class='error'>image not availabe </div>";

                 }
                 else{

                    //iamage is availabe
                    ?>
                    <img src="<?php echo SITEURL;?>images/food/<?php echo $image_name;?> " alt="Chicken with hawaiian Pizza" class="img-responsive img-curve">
                    <?php
                 }
                  
                 ?>
                    
                    </div>

                <div class="food-menu-desc">
                    <h4><?php echo $item_name;?></h4>
                    <p class="food-price">$<?php echo $price;?></p>
                    <p class="food-cuisine"><?php echo $cuisine_type;?></p>
                    <p class="food-detail">
                        <?php echo $description;?>
                    </p>
                    <br>

                    <a href="<?php echo SITEURL;?>order.php?menu_id=<?php echo $id;?>" class="btn btn-primary">Order Now</a>
                </div>
                 </div>
                
    <?php
}
}
else{
    echo "<div class='error'>Food is not available </div>";

}
      ?>

            <div class="clearfix"></div>

            

        </div>

        <p class="text-center">
            <a href="#">See All Foods</a>
        </p>
    </section>
    <!-- fOOD Menu Section Ends Here -->

<!-- Our Capacities Section Starts Here -->
<section class="our-capacities">
    <div class="container">
        <h2 class="text-center">Our Capacities</h2>
        <p style="text-align:center; font-family: 'Open Sans', sans-serif;">
            Drive through our Capacities.
        </p>
        
        <div class="row">
            <div class="col-md-6 col-lg-3">
                <div class="gallery">
                    <img src="images/delivery1.png.jpeg" alt="Services" class="img-responsive">
                    <div class="desc">
                        <a href="<?php echo SITEURL;?>services.php" target="_blank">Services</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3">
                <div class="gallery">
                    <img src="images/promotions3.jpeg" alt="Promotions" class="img-responsive">
                    <div class="desc">
                        <a href="<?php echo SITEURL;?>offers&promotions.php" target="_blank">Offers And Promotions</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3">
                <div class="gallery">
                    <img src="images/facilities.jpeg" alt="Facilities" class="img-responsive">
                    <div class="desc">
                        <a href="<?php echo SITEURL;?>Facilities.php" target="_blank">Facilities</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3">
                <div class="gallery">
                    <img src="images/reservations.jpeg" alt="Reservations" class="img-responsive">
                    <div class="desc">
                        <a href="<?php echo SITEURL;?>Reservations.php" target="_blank">Reservations</a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="clearfix"></div>
        
        <div style="padding:6px;">
            <p style="text-align:center;font-size:medium;font-family: 'Open Sans', sans-serif;">
                Drive through outer clove restaurant services and feel free to experience at a heavenly level.
            </p>
        </div>
    </div>
</section>
<!-- Our Capacities Section Ends Here -->
<h2>Our Location</h2>
<section class="contact_sec">

<iframe height="430" width="350" src="https://bot.dialogflow.com/64d9f3cc-10e3-4deb-8cca-88a3b9842931"></iframe>

<iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15844.606926373297!2d79.8616073!3d6.8724162!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae25bb98c6b492b%3A0x61db3f161d0bcdd7!2sJaya%20Gandhi%20Lodge!5e0!3m2!1sen!2slk!4v1710690727368!5m2!1sen!2slk" width="400" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

<!-- Contact Details -->
<div class="contact">
    <p>
        Address: 200 Galle Rd, Colombo<br>
        Phone: +94 456 789<br>
        Email: info@jayaconnect.com
    </p>
</div>
 </section>

    <?php include("partials-front/footer.php");?>