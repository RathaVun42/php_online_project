const deleteSettings = document.querySelectorAll('#deleteSetting')
deleteSettings.forEach(deleteSetting => {
    deleteSetting.addEventListener('click', function (e) {
        let confirmation = confirm("Do you want to delete?")
        if (confirmation) {
            var id = parseInt(this.dataset.id)
            window.location.href = `./action/setting/delete.php?id=${id}`
        } else {
            e.preventDefault()
        }
    })
});