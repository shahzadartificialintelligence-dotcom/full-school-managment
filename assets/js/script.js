fetch('api/ajax-handlers.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: new URLSearchParams({
        action: 'get_subjects_by_class',
        class_id: 3
    })
})
.then(res => res.json())
.then(data => {
    console.log(data);
});
