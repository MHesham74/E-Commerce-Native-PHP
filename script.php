<script>
    $("._form").submit(function(e) {
        e.preventDefault();
        var name = $("._name").val();
        var subject = $("._subject").val();
        var email = $("._email").val();
        var phone = $("._phone").val();
        var message = $("._message").val();
        // console.log(name, subject, email, phone, message);
        if (!name) {
            $("._name").attr("placeholder", "Please enter your name").addClass("redp");
        }
        if (!subject) {
            $("._subject").attr("placeholder", "Please enter your subject").addClass("redp");
        }
        if (!email) {
            $("._email").attr("placeholder", "Please enter your email").addClass("redp");
        }
        if (!phone) {
            $("._phone").attr("placeholder", "Please enter your phone number").addClass("redp");
        }
        if (!message) {
            $("._message").attr("placeholder", "Please enter your message").addClass("redp");
        }
        if (name && subject && email && phone && message) {
            $.post("functions/addMessage.php", {
                    name: name,
                    subject: subject,
                    email: email,
                    phone: phone,
                    message: message
                },
                function(data) {
                    $(".call").html(data);
                    setTimeout(() => {
                        $("._name").val("");
                        $("._subject").val("");
                        $("._email").val("");
                        $("._phone").val("");
                        $("._message").val("");
                        $(".suc_div").css("display", "none");
                    }, 2000);
                })
            // $.ajax({
            //     url: "contact_process.php",
            //     method: "POST",
            //     data: {
            //         name: name,
            //         subject: subject,
            //         email: email,
            //         phone: phone,
            //         message: message
            //     },
            //     success: function(response) {
            //         alert(response);
            //         // Optionally, you can clear the form fields after successful submission
            //         $("._name").val("");
            //         $("._subject").val("");
            //         $("._email").val("");
            //         $("._phone").val("");
            //         $("._message").val("");
            //     },
            //     error: function(xhr, status, error) {
            //         alert("An error occurred while submitting the form. Please try again.");
            //     }
            // });
        }
    });
</script>