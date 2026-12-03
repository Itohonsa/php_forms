document.querySelectorAll('.ajax-form').forEach(form => {

    form.addEventListener('submit', function(e) {

        e.preventDefault();

        fetch(form.action, {
            method: 'POST',
            body: new FormData(form)
        })
        .then(response => response.text())
        .then(data => {
            console.log(data);
        });

    });

});