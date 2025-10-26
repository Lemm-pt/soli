// main.js

// ================================================================
function gerarPassword(numLetras){
    //gerar uma password aleatória
    let text_password = document.getElementById('text_password');

    let caracteres = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!?()%';
    let codigo = '';
    for(let i=0; i < numLetras ; i++){
        let r = Math.floor( Math.random() * caracteres.length) + 1;
        codigo += caracteres.substr(r,1);
    }

    //coloca o código no campo da password
    text_password.value = codigo;    
}

//funções para as checks de permissão do form inserir utilizadores em admin utilizadores-adicionar.php
//================================================================================================
//input:checkbox vai buscar todas as inputs que existe onde será chamada a função e coloca propriedade tudo checkado false
function checksTodas(){
    $('input:checkbox').prop('checked', true);
}
//================================================================================================
//input:checkbox vai buscar todas as inputs que existe onde será chamada a função e coloca propriedade tudo checkado false
function checksNenhumas(){
    $('input:checkbox').prop('checked', false);
}

//================================================================================================
function checks(estado){//função que faz o mesmo efeito das duas anteriores
    $('input:checkbox').prop('checked', estado);
}


//===================================================================================================
// calcular valor total do inserir novo produto

// function calcular() {
//   var valor = document.getElementById('valor').value;


//   var quantidade_armazem = document.getElementById('quantidade_armazem').value;
//   var quantidade_1 = document.getElementById('quantidade_1').value;
//   var quantidade_2 = document.getElementById('quantidade_2').value;
//   var quantidade_3 = document.getElementById('quantidade_3').value;
//   var quantidade_4 = document.getElementById('quantidade_4').value;
//   var quantidade_5 = document.getElementById('quantidade_5').value;
//   var total_quantidade = parseInt(quantidade_armazem) + parseInt(quantidade_1) + parseInt(quantidade_2) + parseInt(quantidade_3) + parseInt(quantidade_4) + parseInt(quantidade_5);
//   var total = valor * parseInt(total_quantidade);
//   document.getElementById('valor_total_div').innerHTML = ' Total: €' + parseFloat(total,3) ;
//   document.getElementById('quantidade_total_div').innerHTML = ' Quantidade Total: ' + total_quantidade;
// }




//===================================================================================================

// function PesquisarProduto() {
//   // Declare variables
//   var input, filter, ul, li, a, i, txtValue;
//   input = document.getElementById('myInput');
//   filter = input.value.toUpperCase();
//   ul = document.getElementById("myUL");
//   li = ul.getElementsByTagName('li');

//   // Loop through all list items, and hide those who don't match the search query
//   for (i = 0; i < li.length; i++) {
//     a = li[i].getElementsByTagName("a")[0];
//     txtValue = a.textContent || a.innerText;
//     if (txtValue.toUpperCase().indexOf(filter) > -1) {
//       li[i].style.display = "";
//     } else {
//       li[i].style.display = "none";
//     }
//   }
// }


// // <!-- //================================================================= -->
     // validar for de adicionar
// function validarFormAdicionar(){


//   var text_armazem = document.getElementById('text_armazem').value;
//   var text_local_1 = document.getElementById('text_local_1').value;
//   var text_local_2 = document.getElementById('text_local_2').value;
//   var text_local_3 = document.getElementById('text_local_3').value;
//   var text_local_4 = document.getElementById('text_local_4').value;
//   var text_local_5 = document.getElementById('text_local_5').value;

//   var text_quantidade_armazem = document.getElementById('text_quantidade_armazem').value;
//   var text_quantidade_1 = document.getElementById('text_quantidade_1').value;
//   var text_quantidade_2 = document.getElementById('text_quantidade_2').value;
//   var text_quantidade_3 = document.getElementById('text_quantidade_3').value;
//   var text_quantidade_4 = document.getElementById('text_quantidade_4').value;


//   // var text_designacao = form_adicionar.text_designacao.value;
//   var text_designacao = document.getElementById('text_designacao').value;
 
  
//   window.document.write("  <br> mmmm");

  
//   if(text_designacao == ""){
//       alert('Preencha o campo designação.');
//       form_adicionar.text_designacao.focus();
//       return false;
//   }
  
//   if(text_armazem == "" && text_quantidade_armazem != 0  ){
//       alert('Quantidade inserida em armazem, mas não selecionou armazem.');
//       form_adicionar.text_quantidade_armazem.focus();
//       return false;
//   }

//   if(text_local_1 == "" && text_quantidade_1 != 0  ){
//     alert('Quantidade inserida em local 1, mas não inseriu nome de local.');
//     form_adicionar.text_local_1.focus();
//     return false;
// }

// if(text_local_2 == "" && text_quantidade_2 != 0  ){
//   alert('Quantidade inserida em local 1, mas não inseriu nome de local.');
//   form_adicionar.text_local_2.focus();
//   return false;
// }
// if(text_local_3 == "" && text_quantidade_3 != 0 ){
//   alert('Quantidade inserida em local 1, mas não inseriu nome de local.');
//   form_adicionar.text_local_3.focus();
//   return false;
// }
// if(text_local_4 == "" && text_quantidade_4 != 0  ){
//   alert('Quantidade inserida em local 1, mas não inseriu nome de local.');
//   form_adicionar.text_local_4.focus();
//   return false;
// }
// if(text_local_5 == "" && text_quantidade_5 != 0  ){
//   alert('Quantidade inserida em local 1, mas não inseriu nome de local.');
//   form_adicionar.text_local_5.focus();
//   return false;
// }

// if(text_armazem =! "" && text_quantidade_armazem == 0  ){
//   alert('Quantidade inserida em armazem, mas não selecionou armazem.');
//   form_adicionar.text_quantidade_armazem.focus();
//   return false;
// }

// if(text_local_1 != "" && text_quantidade_1 == 0 ){
// alert('Quantidade inserida em local 1, mas não inseriu nome de local.');
// form_adicionar.text_local_1.focus();
// return false;
// }

// if(text_local_2 != "" && text_quantidade_2 == 0  ){
// alert('Quantidade inserida em local 1, mas não inseriu nome de local.');
// form_adicionar.text_local_2.focus();
// return false;
// }
// if(text_local_3 != "" && text_quantidade_3 == 0  ){
// alert('Quantidade inserida em local 1, mas não inseriu nome de local.');
// form_adicionar.text_local_3.focus();
// return false;
// }
// if(text_local_4 != "" && text_quantidade_4 == 0  ){
// alert('Quantidade inserida em local 1, mas não inseriu nome de local.');
// form_adicionar.text_local_4.focus();
// return false;
// }
// if(text_local_5 != "" && text_quantidade_5 == 0  ){
// alert('Quantidade inserida em local 1, mas não inseriu nome de local.');
// form_adicionar.text_local_5.focus();
// return false;
// }


// if(
//   text_local_5 == text_local_4 && text_local_5 != '' ||
//   text_local_5 == text_local_3 && text_local_5 != '' ||
//   text_local_5 == text_local_2 && text_local_5 != '' ||
//   text_local_5 == text_local_1 && text_local_5 != '' ||
//   text_local_4 == text_local_3 && text_local_4 != '' ||
//   text_local_4 == text_local_2 && text_local_4 != '' ||
//   text_local_4 == text_local_1 && text_local_4 != '' ||
//   text_local_3 == text_local_2 && text_local_3 != '' ||
//   text_local_3 == text_local_1 && text_local_3 != '' ||
//   text_local_2 == text_local_1 && text_local_2 != '' 
// ){
//   alert('Existe 2 locais com o mesmo nome.');
//   return false;

// }
  
  


// }



  //funcao mensagem«ns de informação
function mensagemInfo(mensagem) {
 alert(mensagem);
}

  
  
    // ==============================================================================================0
    // ==============================================================================================0
    // ==============================================================================================0
    // ==============================================================================================0
   
    // =============================================    botao top ==================================================
//     // When the user scrolls down 20px from the top of the document, show the button
//     window.onscroll = function() {scrollFunction()};

//     function scrollFunction() {
//       if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
//         document.getElementById("myBtn").style.display = "block";
//       } else {
//         document.getElementById("myBtn").style.display = "none";
//       }
//     }

//     // When the user clicks on the button, scroll to the top of the document
// function topFunction() {
//   document.body.scrollTop = 0; // For Safari
//   document.documentElement.scrollTop = 0; // For Chrome, Firefox, IE and Opera
// }





// //mecanismo para ver oo código em texto ou password e limpar campo de email
//    //evento click para o botão ver pass
//    $("#btn-ver").on('click',function(){ // ou  $("btn_ver").click('function()')
//       //console.log('aqui pass'); //para testes
//      if( $("#text-codigo").prop('type') == 'password'){//se o tipo de input fôr password
//           $("#text-codigo").attr('type', 'text');//clicando passa a ser tipo text
//      }else{
//           $("#text-codigo").attr('type', 'password');//clicando novamente volta a ser tipo password
//      }
//    });


//    $("#btn-ver1").on('click',function(){ // ou  $("btn_ver").click('function()')
//    //console.log('aqui pass'); //para testes
//   if( $("#text-codigo1").prop('type') == 'password'){//se o tipo de input fôr password
//        $("#text-codigo1").attr('type', 'text');//clicando passa a ser tipo text
//   }else{
//        $("#text-codigo1").attr('type', 'password');//clicando novamente volta a ser tipo password
//   }
// });
  
     
  

