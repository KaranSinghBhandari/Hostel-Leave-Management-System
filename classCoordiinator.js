function validate(){
    returnVal=true;
    let id=document.getElementById("cc-id").value;
    let pass=document.getElementById("password").value;
    let id_error=document.getElementById("id_error");
    let pass_error=document.getElementById("pass_error");

    id_error.innerHTML="";
    pass_error.innerHTML="";

    if(id==""){
        id_error.innerHTML="*Class Coordinator ID cannot be empty";
        returnVal=false;
    }
    if(pass==""){
        pass_error.innerHTML="*Password cannot be empty";
        returnVal=false;
    }
    return returnVal;
}