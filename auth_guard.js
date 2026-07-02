(function () {
    fetch('auth_status.php', {
        cache: 'no-store',
        credentials: 'same-origin'
    })
        .then(function (response) {
            return response.json();
        })
        .then(function (status) {
            if (!status.loggedIn) {
                window.location.replace('login.php?login_required=1');
            }
        })
        .catch(function () {
            window.location.replace('login.php?login_required=1');
        });
})();
