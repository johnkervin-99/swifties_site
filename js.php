<?php $page = basename($_SERVER['PHP_SELF']); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
<script src="https://kit.fontawesome.com/450ad5ea3e.js" crossorigin="anonymous"></script>

<script>
    const passwordInput = document.getElementById('password');
    const showPasswordCheckbox = document.getElementById('showPassword');

    showPasswordCheckbox.addEventListener('change',function() {
        if (this.checked){
            passwordInput.type = 'text';
        }else{
            passwordInput.type = 'password';
        }
    });

</script>

