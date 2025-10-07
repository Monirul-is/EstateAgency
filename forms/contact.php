<?php

  // Replace monirulbd7197@gmail.com with your real receiving email address
  // $receiving_email_address = 'monirulbd7197@gmail.com';

  // if( file_exists($php_email_form = '../assets/vendor/php-email-form/php-email-form.php' )) {
  //   include( $php_email_form );
  // } else {
  //   die( 'Unable to load the "PHP Email Form" Library!');
  // }

  // $contact = new PHP_Email_Form;
  // $contact->ajax = true;
  
  // $contact->to = $receiving_email_address;
  // $contact->from_name = $_POST['name'];
  // $contact->from_email = $_POST['email'];
  // $contact->subject = $_POST['subject'];

  // // Uncomment below code if you want to use SMTP to send emails. You need to enter your correct SMTP credentials
  // /*
  // $contact->smtp = array(
  //   'host' => 'example.com',
  //   'username' => 'example',
  //   'password' => 'pass',
  //   'port' => '587'
  // );
  // */

  // $contact->add_message( $_POST['name'], 'From');
  // $contact->add_message( $_POST['email'], 'Email');
  // $contact->add_message( $_POST['message'], 'Message', 10);

  // echo $contact->send();
//server conect
define ("SERVER","localhost");
define ("USERNAME","wdev");
define ("PASSWORD","12345");
define ("DATABASENAME","agency");

  class Database{

      //propartis
      public $server_name = SERVER;
      public $user_name = USERNAME;
      public $password = PASSWORD;
      public $database_name = DATABASENAME;


      public $error;
      public $connection;



        //methods

      public function __construct(){
        
        $this->dbConnect();
      }


      public function dbConnect(){

        $this->connection = mysqli_connect($this->server_name ,$this->user_name, $this->password, $this->database_name );

        if($this->connection){

          // echo "Database connection established";

        }else{
          $this->error = "Database connection Failed";

          return false;


        }

      }
          //insert function
      public function insert($sql){

          $result = mysqli_query($this->connection,$sql ) or die($this->connection->error.__LINE__);
        
          if($result){
            return $result;
          }else{
            return false;
          }
      }

      //select function

      public function select($sql){

          $result = mysqli_query($this->connection,$sql ) or die($this->connection->error.__LINE__);
        
          if(mysqli_num_rows($result) > 0){
              return $result;
          }else{
            return false;
          }
      }

      

     //update function
        public function update($sql){
            
            $result = mysqli_query($this->connection, $sql) or die($this->connection->error.__LINE__);
            
            if($result){
                return $result;
            }else{
                return false;
            } 
            
        }

        //delete function
        public function delete($sql){
            
            $result = mysqli_query($this->connection, $sql) or die($this->connection->error.__LINE__);
            
            if($result){
                return $result;
            }else{
                return false;
            } 
            
        }


  }





  include("config/database.php");
  $db= new Database();
  $message = "";

  if(isset($_POST['submit'])){

    //variablel data collection

    $name= $_POST["name"];
    $email = $_POST["email"];
    $subject = $_POST["subject"];
    $message = $_POST["message"];

    if(empty($name) || empty($email) || empty($subject) ||empty($message)){

      $message = "All filds must be fillup";
    }else{
      $sql = "INSERT INTO `contact1`(`name`, `email`, `subject`, `message`) VALUES ('$name','$email','$subject','$message')";
      $result = $db->insert($sql);

      if($result){
        $message = "Your message submisson succesfull..";
      }else{
        $message = "Process failed Try again!!";
      }
    }

    echo "<script>
        alert('$message');
      </script>";





  }



?>
