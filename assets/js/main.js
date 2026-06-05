
console.log("JS FILE IS RUNNING");
document.addEventListener("DOMContentLoaded", () => {
    const registerForm = document.getElementById("registerForm");

    if (registerForm) {
        registerForm.addEventListener("submit", function (e) {
            if (this.password.value.length < 6) {
                alert("Password must be at least 6 characters.");
                e.preventDefault();
            }
        });
    }

    document.querySelectorAll(".like-btn").forEach(button => {
        console.log("ok");
        button.addEventListener("click", function () {
            const recipeId = this.dataset.recipeId;

            fetch("/CookBook/actions/like_recipe.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: `recipe_id=${recipeId}`
            })
                .then(data => {
                    console.log("Response:", data);
                    location.reload();
                });
        });
    });
});

console.log("we reached here");
function changePasswordVisibility(){
    var i = document.getElementById("password_field");
    if(i.type=== "password"){
        i.type = "text";
    }
    else{
        i.type = "password";
    }
}