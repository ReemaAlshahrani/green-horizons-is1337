// Sign-in form validation and event handling

var signinForm;
var signinBtn;
var usernameInput;
var passwordInput;
var messageDiv;

function start()
{
    signinForm = document.getElementById( "signinForm" );
    signinBtn = document.getElementById( "signinBtn" );
    usernameInput = document.getElementById( "signinUsername" );
    passwordInput = document.getElementById( "signinPassword" );
    messageDiv = document.getElementById( "signinMessage" );

    signinBtn.addEventListener( "click", checkFields, false );
    signinForm.addEventListener( "submit", submitForm, false );
} 

function checkFields()
{
    validateLogin();
} 

function submitForm( event )
{
    event.preventDefault();

    if ( validateLogin() )
    {
        window.location.href = "survey.html";
    } 
} 

function validateLogin()
{
    var username = usernameInput.value;
    var password = passwordInput.value;

    if ( username === "" && password === "" )
    {
        messageDiv.innerHTML = "<p style='color: red;'>Please enter username and password.</p>";
        return false;
    } 
    else if ( username === "" )
    {
        messageDiv.innerHTML = "<p style='color: red;'>Please enter username.</p>";
        return false;
    } 
    else if ( password === "" )
    {
        messageDiv.innerHTML = "<p style='color: red;'>Please enter password.</p>";
        return false;
    } 
    else
    {
        messageDiv.innerHTML = "<p style='color: green;'>Welcome, " + username + ".</p>";
        return true;
    } 
} 

window.addEventListener( "load", start, false );