function validateForm(){
  if(
    document.getElementById("name").value === "" ||
    document.getElementById("course").value === "" ||
    document.getElementById("year").value === ""
  ){
    alert("All fields are required!");
    return false;
  }
  return true;
}

function confirmDelete(){
  return confirm("Are you sure?");
}
