function validate(){
    returnVal=true;
    let id=document.getElementById("id").value;
    let pass=document.getElementById("pass").value;
    let id_error=document.getElementById("id_error");
    let pass_error=document.getElementById("pass_error");

    id_error.innerHTML="";
    pass_error.innerHTML="";

    if(id==""){
        id_error.innerHTML="*Student ID cannot be empty";
        returnVal=false;
    }
    else if(id.length!=8){
        id_error.innerHTML="*Student ID must be 8 digits";
        returnVal=false;
    }
    if(pass==""){
        pass_error.innerHTML="*Password cannot be empty";
        returnVal=false;
    }
    return returnVal;
}