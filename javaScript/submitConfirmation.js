const forms = document.querySelectorAll('#form')
forms.forEach(form =>{
   form.addEventListener("submit",function(e){
        const inputs = this.querySelectorAll('input')
        inputs.forEach(input => {
            if(input.value.trim() == ""){
                e.preventDefault()
                input.classList.add('errorInp')
                input.addEventListener("focus", function(){
                    this.classList.remove('errorInp')
                })
            }else{
                input.classList.remove('errorInp')
            }
        });
    })
})
