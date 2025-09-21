<?php
servername="127.0.0.1";
dbusername="root";
dbpassword="W7301@jqir#";
dbname="dho";

conn=new mysqli(servername,dbusername,dbpassword,dbname);

if(conn->connect_error) {
    die("Connection failed:".conn->connect_error);

    if(_SERVER["REQUEST_METHOD"]=="POST"){
    USERNAME=_POST['USERNAME'];
    PASSWORD=_POST['PASS_WORD'];

   /* USERNAME=conn->real_escape_string(USERNAME);
    PASS_WORD=conn->real_escape_sstring(PASS_WORD);*/

    sql="SELECT*FROM login_table WHERE USERNAME='USERNAME' AND PASSWORD='PASS_WORD'";
    result=conn->query(sql);

    if (result->num_rows===1)
        echo"LOGIN SUCCESFUL. WELCOME";
       // header("LOCATION:course.php");
       // exit();
    
    else
        echo"INVALID CREDENTIALS.";

    }

    
   // $conn->close();

?>