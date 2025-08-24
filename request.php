<?php
include("connection.php");
session_start();

if (isset($_POST['submit']) && $_POST['event_id']) {

    $name = $_POST['fullname'];
    $rollno = $_POST['rollno'];
    $phno = $_POST['phone'];
    $course = $_POST['course'];
    $departement = $_POST['department'];
    $gender = $_POST['gender'];
    $sem = $_POST['semester'];
    $event_id = $_POST['event_id'];
    

    $query = "INSERT INTO booking (`rollno`, `full_name`, `phno`, `course`, `departement`, `sem`, `gender`, `event_id`) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
              
    $data = $conn->prepare($query);
    $result = $data->execute([$rollno, $name, $phno, $course, $departement, $sem, $gender, $event_id]);

    if ($result) {
        header("Location: booking.php?id=$event_id&submitted=1");
        exit();
    } else {
        echo "Booking failed.";
    }

}
else if(isset($_POST['createAccount'])){
    

    $fullname=$_POST["fullname"];
    $email=$_POST["email"];
    $password=$_POST["password"];
    $adminRole=$_POST["role"];
    $adminid=$_POST['id'];


        $query="SELECT * FROM signup WHERE email=?";
        $result=$conn->prepare($query);
        $result->execute([$email]);
        $data=$result->fetch();

        if($data){
            if($email===$data['email']){
                header("Location: signup/signup.php?found=1");
                exit();       
            }
        }else{
             $query="INSERT INTO signup (`full_name`,`email`,`password`,`role`)
           values (?,?,?,?)";
          $result=$conn->prepare($query);
   
        if($result->execute([$fullname,$email,$password,$adminRole])){
         $_SESSION['role'] = $adminRole;
         $_SESSION['email'] = $email;
         $_SESSION['name'] = $fullname;

            if($adminRole=="user"){
                  header("location: events.php");
                  exit();
            }
            else if($adminRole=="admin"){
                  header("location: admin.php");
                  exit();
            }
        
        }
        else{
            echo "not register admin";
        }
      }

}
else if(isset($_POST['login'])){

        $password=$_POST['password'];
        $email=$_POST['email'];

        $query="SELECT * FROM signup WHERE email=?";
        $result=$conn->prepare($query);
        $result->execute([$email]);
        $data=$result->fetch();

        if($data){

            if($password===$data['password'])
             {
                $_SESSION['email'] = $data['email'];
                $_SESSION['name'] = $data['full_name'];
                $_SESSION['role'] = $data['role'];

                if($data['role']==="user"){
                     header("location: events.php");
                     exit();
                }
                else if($data['role']==="admin"){
                     header("location: admin.php");
                     exit();
                }
               
             }
            else if($password!==$data['password']){
                header("Location: signup/login.php?error=password");
                exit();
            }
          }else{//email not found
            header("Location: signup/login.php?error=email");
            exit();
         }

}    

else if(isset($_POST["create-event"])){
    $submitted=false;
    $title=$_POST['title'];
    $description=$_POST['description'];
    $date=$_POST['start-date'];
    $startTime=$_POST['start-time'];
    $endTime=$_POST['end-time'];
    $location=$_POST['venue'];
    $category=$_POST['category'];

    $query="INSERT INTO events (`event_title`,`description`,`date`,`startTime`,`endTime`,`location`,`category`) value (?,?,?,?,?,?,?)";
    $result=$conn->prepare($query);

     if ($result->execute([$title, $description, $date, $startTime,$endTime, $location, $category])) {
        
        header("location: addevent.php?id=$event_id&submitted=1");
        exit();
    } else {
        echo "Failed to add event.";
    }
}
else if(isset($_GET['logout'])){
        session_unset();
        session_destroy();
        header("location: index.php");
        exit();
}
else if(isset($_GET['id']) && isset($_GET['action'])){

    $id=$_GET['id'];
    $action=$_GET['action'];

    if($action=='edit' && $id){
        header("location: edit.php");
        exit();
    }
    else if($action=='delete' && $id){
    $query="DELETE FROM events where events_id=?";
    $result=$conn->prepare($query);
    
    if($result->execute([$id])){
        
        header("location: adminViewEvent.php?deleted=1");
        exit();
      
    }else{
        header("Location: adminViewEvent.php?deleted=0");
        exit();
    }

    }

   
}

else if(isset($_POST["editButton"])){
     
    $events_id= $_POST['events_id'];
    $title=$_POST['title'];
    $description=$_POST['description'];
    $date=$_POST['date'];
    $startTime=$_POST['start-time'];
    $endTime=$_POST['end-time'];
    $location=$_POST['venue'];
    $category=$_POST['category'];

    $query="UPDATE events SET event_title=?, description=?, date=?, startTime=?,endTime=?, location=?, category=? WHERE events_id=?";
    
    $result=$conn->prepare($query);

     if ($result->execute([$title, $description, $date, $startTime,$endTime, $location, $category,$events_id])) {
        header("location: adminViewEvent.php?id=$events_id&submitted=1");
        exit();
    } else {
        echo "Failed to update event.";
    }
}

?>