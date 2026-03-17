const editSettings = document.querySelectorAll('#editSetting')
editSettings.forEach( editSetting =>{

    editSetting.addEventListener('click', function(e){
        var id = parseInt(this.dataset.id)
        window.location.href = `./action/setting/edit.php?id=${id}`
})
})
