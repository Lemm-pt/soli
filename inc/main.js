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

function calcular() {


  var bobines_nucleo = document.getElementById('fios_camada_ci').value;
  document.getElementById('valor_total_fios_ci').innerHTML = '  <img src="../images/bobine_1.png" alt="bobine"><br> Total Bobines: ' + parseInt(bobines_nucleo) ;


  var total_bobines = 0;
  var bobines_nucleo = document.getElementById('bobines_nucleo').value;
  var bobines_camada_1 = document.getElementById('bobines_camada_1').value;
  var bobines_camada_2 = document.getElementById('bobines_camada_2').value;
  var bobines_camada_3 = document.getElementById('bobines_camada_3').value;
  var bobines_camada_4 = document.getElementById('bobines_camada_4').value;
  var bobines_camada_5 = document.getElementById('bobines_camada_5').value;
  total_bobines = parseInt(bobines_nucleo) + parseInt(bobines_camada_1) + parseInt(bobines_camada_2) + parseInt(bobines_camada_3) + parseInt(bobines_camada_4) + parseInt(bobines_camada_5);
 // var total_kilos = valor * parseInt(total_quantidade);
  document.getElementById('valor_total_div').innerHTML = '  <img src="../images/bobine_1.png" alt="bobine"><br> Total Bobines: ' + parseInt(total_bobines) ;
 // document.getElementById('quantidade_total_div').innerHTML = ' Quantidade Total: ' + total_quantidade;



 var total_fios = 0;
 
 var fios_camada_1 = document.getElementById('fios_camada_1').value;
 var fios_camada_2 = document.getElementById('fios_camada_2').value;
 var fios_camada_3 = document.getElementById('fios_camada_3').value;
 var fios_camada_4 = document.getElementById('fios_camada_4').value;

 total_fios = parseInt(fios_camada_1) + parseInt(fios_camada_2) + parseInt(fios_camada_3) + parseInt(fios_camada_4) ;
// var total_kilos = valor * parseInt(total_quantidade);
 document.getElementById('valor_total_fios__div').innerHTML = '  <img src="../images/bobine_1.png" alt="bobine"><br>  Bobines alimentação: ' + parseInt(total_fios) ;




 }




//===================================================================================================

function PesquisarProduto() {
  // Declare variables
  var input, filter, ul, li, a, i, txtValue;
  input = document.getElementById('myInput');
  filter = input.value.toUpperCase();
  ul = document.getElementById("myUL");
  li = ul.getElementsByTagName('li');

  // Loop through all list items, and hide those who don't match the search query
  for (i = 0; i < li.length; i++) {
    a = li[i].getElementsByTagName("a")[0];
    txtValue = a.textContent || a.innerText;
    if (txtValue.toUpperCase().indexOf(filter) > -1) {
      li[i].style.display = "";
    } else {
      li[i].style.display = "none";
    }
  }
}





// // <!-- //================================================================= -->
     // validar for de adicionar
function validarFormAdicionar(){


  // var maquinas = $("input:checkbox").is(':checked').size();
  // if (maquinas == 0) {
  //  alert("Selecione uma maquina e um destino.");
  // }

  
var produto =        '';
var diametro =       '';
var fieira_final =   '';
var velocidade =     '';
var metros_pedidos = '';
var material =       '';
var metros_paragem = '';
var maquina = '';
var destino = '';
 


   produto =        document.getElementById('text_produto').value;
   diametro =       document.getElementById('text_diametro').value;
   fieira_final =   document.getElementById('fieira_final').value;
   velocidade =     document.getElementById('velocidade').value;
   metros_pedidos = document.getElementById('text_metros_pedidos').value;
   material =       document.getElementById('text_material').value;
   metros_paragem = document.getElementById('metros_paragem').value;
 



  if(produto == ""){
      alert('Preencha o campo produto.');
      form_adicionar.produto.focus();
      return false;
  }

  if(diametro == ""){
    alert('Preencha o campo diametro.');
    form_adicionar.diametro.focus();
    return false;
}

if(fieira_final == ""){
  alert('Preencha o campo da fieira final.');
  form_adicionar.fieira_final.focus();
  return false;
}

if(velocidade == ""){
  alert('Preencha o campo velocidade.');
  form_adicionar.velocidade.focus();
  return false;
}

if(metros_pedidos == ""){
  alert('Preencha o campo metros pedidos.');
  form_adicionar.metros_pedidos.focus();
  return false;
}

if(material == ""){
  alert('Preencha o campo material.');
  form_adicionar.material.focus();
  return false;
}

if(metros_paragem == ""){
  alert('Preencha o campo metros paragem.');
  form_adicionar.metros_paragem.focus();
  return false;
}


var maquina = document.getElementsByTagName('check_maquina').value;
if(maquina == ""){
  alert('Selecione uma opção em máquinas.');
  form_adicionar.maquina.focus();
  return false;
}

var destino = document.getElementsByTagName('text_destino').value;
if(destino == ""){
  alert('Selecione uma opção em destino.');
  form_adicionar.destino.focus();
  return false;
}
  

}























function validarFormAdicionar_CN(){

var count_id=0;
for (let index = 0; index < 12; index++) { 
  
  if (document.form_cn.check_maquina_cn[index].checked == false ) {
       
          count_id++;
  }
}
if(count_id ==12){
  alert('Por favor, selecione a máquina  em Máquina.');
  return false;
}

var count_id_destino=0;
for (let index_destino = 0; index_destino < 29; index_destino++) { 
  
  if (document.form_cn.check_destino_cn[index_destino].checked == false ) {
       
    count_id_destino++;
  }
}
if(count_id_destino ==29){
  alert('PPor favor, selecione a máquina de destino em Destino.');
  return false;
}


// if (document.form_cn.paso_max_camada_1.value < document.form_cn.paso_min_camada_1.value ) {
//   alert("O passo minímo da camada 1 não pode ser maior do que o passo máximo");
//     return ;
// }

// if (document.form_cn.paso_max_camada_2.value < document.form_cn.paso_min_camada_2.value ) {
//   alert("O passo minímo da camada 2 não pode ser maior do que o passo máximo");
//     return ;
// }

// if (document.form_cn.paso_max_camada_3.value < document.form_cn.paso_min_camada_3.value ) {
//   alert("O passo minímo da camada 3 não pode ser maior do que o passo máximo");
//     return ;
// }

// if (document.form_cn.paso_max_camada_4.value < document.form_cn.paso_min_camada_4.value ) {
//   alert("O passo minímo da camada 4 não pode ser maior do que o passo máximo");
//     return ;
// }

// if (document.form_cn.diametro_max_camada_1.value < document.form_cn.diametro_min_camada_1.value ) {
//   alert("O Diâmetro minímo da camada 1 não pode ser maior do que o Diâmetro máximo");
//     return ;
// }

// if (document.form_cn.diametro_max_camada_2.value < document.form_cn.diametro_min_camada_2.value ) {
//   alert("O Diâmetro minímo da camada 2 não pode ser maior do que o Diâmetro máximo");
//     return ;
// }

// if (document.form_cn.diametro_max_camada_3.value < document.form_cn.diametro_min_camada_3.value ) {
//   alert("O Diâmetro minímo da camada 3 não pode ser maior do que o Diâmetro máximo");
//     return ;
// }

// if (document.form_cn.diametro_max_camada_4.value < document.form_cn.diametro_min_camada_4.value ) {
//   alert("O Diâmetro minímo da camada 4 não pode ser maior do que o Diâmetro máximo");
//     return ;
// }

// if (document.form_cn.fieira_formato_camada_1.value < document.form_cn.fieira_compacto_camada_1.value ) {
//   alert("A fieira de formatação da camada 1 não pode ser maior do que a fieira de compactação");
//     return ;
// }

// if (document.form_cn.fieira_formato_camada_2.value < document.form_cn.fieira_compacto_camada_2.value ) {
//   alert("A fieira de formatação da camada 2 não pode ser maior do que a fieira de compactação");
//     return ;
// }

// if (document.form_cn.fieira_formato_camada_3.value < document.form_cn.fieira_compacto_camada_3.value ) {
//   alert("A fieira de formatação da camada 3 não pode ser maior do que a fieira de compactação");
//     return ;
// }

// if (document.form_cn.fieira_formato_camada_4.value < document.form_cn.fieira_compacto_camada_4.value ) {
//   alert("A fieira de formatação da camada 4 não pode ser maior do que a fieira de compactação");
//     return ;
// }

}





function validarFormAdicionar_CI(){


  var count_id=0;
for (let index = 0; index < 6; index++) { 
  
  if (document.form_ci.check_maquina_ci[index].checked == false ) {
       
          count_id++;
  }
}
if(count_id ==6){
  alert('Por favor, selecione a máquina em Máquina.');
  return false;
}

var count_id_destino=0;
for (let index_destino = 0; index_destino < 7; index_destino++) { 
  
  if (document.form_ci.check_destino_ci[index_destino].checked == false ) {
       
    count_id_destino++;
  }
}
if(count_id_destino ==7){
  alert('Por favor, selecione a máquina de destino em Destino.');
  return false;
}

if (document.form_ci.paso_max_camada_ci.value < document.form_ci.paso_min_camada_ci.value ) {
  alert("O passo minímo dos fios de ecrã não pode ser maior do que o passo máximo");
    return ;
  }

if (document.form_ci.paso_max_fita_sobre_ci.value < document.form_ci.paso_min_fita_sobre_ci.value ) {
  alert("O passo minímo da fita sobre não pode ser maior do que o passo máximo");
    return ;
}

if (document.form_ci.paso_max_fita_sub_ci.value < document.form_ci.paso_min_fita_sub_ci.value ) {
  alert("O passo minímo da fita sub não pode ser maior do que o passo máximo");
    return ;
}

if (document.form_ci.paso_max_fita_outra_1_ci.value < document.form_ci.paso_min_fita_outra_1_ci.value ) {
  alert("O passo minímo da fita outra 1 não pode ser maior do que o passo máximo");
    return ;
}

if (document.form_ci.paso_max_fita_outra_2_ci.value < document.form_ci.paso_min_fita_outra_2_ci.value ) {
  alert("O passo minímo da fita outra 2 não pode ser maior do que o passo máximo");
    return ;
}



}


function validarFormAdicionarIsolados(){

  var count_id=0;
for (let index = 0; index < 6; index++) { 
  
  if (document.form_le.check_maquina_le[index].checked == false ) {
       
          count_id++;
  }
}
if(count_id ==6){
  alert('Por favor, selecione a máquina em Máquina.');
  return false;
}

var count_id_destino=0;
for (let index_destino = 0; index_destino < 12; index_destino++) { 
  
  if (document.form_le.check_destino_le[index_destino].checked == false ) {
       
    count_id_destino++;
  }
}
if(count_id_destino == 12){
  alert('Por favor, selecione a máquina de destino em Destino.');
  return false;
}


}






  //funcao mensagem«ns de informação
function mensagemInfo(mensagem) {
 alert(mensagem);
}

  
    // ==============================================================================================0
   
    // =============================================    botao top ==================================================
    // When the user scrolls down 20px from the top of the document, show the button
    window.onscroll = function() {scrollFunction()};

    function scrollFunction() {
      if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
        document.getElementById("myBtn").style.display = "block";
      } else {
        document.getElementById("myBtn").style.display = "none";
      }
    }

    // When the user clicks on the button, scroll to the top of the document
function topFunction() {
  document.body.scrollTop = 0; // For Safari
  document.documentElement.scrollTop = 0; // For Chrome, Firefox, IE and Opera
}





//mecanismo para ver oo código em texto ou password e limpar campo de email
   //evento click para o botão ver pass
   $("#btn-ver").on('click',function(){ // ou  $("btn_ver").click('function()')
      //console.log('aqui pass'); //para testes
     if( $("#text-codigo").prop('type') == 'password'){//se o tipo de input fôr password
          $("#text-codigo").attr('type', 'text');//clicando passa a ser tipo text
     }else{
          $("#text-codigo").attr('type', 'password');//clicando novamente volta a ser tipo password
     }
   });


   $("#btn-ver1").on('click',function(){ // ou  $("btn_ver").click('function()')
   //console.log('aqui pass'); //para testes
  if( $("#text-codigo1").prop('type') == 'password'){//se o tipo de input fôr password
       $("#text-codigo1").attr('type', 'text');//clicando passa a ser tipo text
  }else{
       $("#text-codigo1").attr('type', 'password');//clicando novamente volta a ser tipo password
  }
});
  
     
  

