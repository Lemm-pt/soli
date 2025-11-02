<?php
//===========================Rodape=========================
////Rodape da página web
//===========================Rodape=========================
?>



<!-- ----------------------------------------------------------------- -->
 <?php  //fechamento do div class bg-white que pertence e começa no inicio do body 
 //em cabecalho.php para que o rodape assim se mantenha sempre no fundo  ?>
</div>
<!-- ----------------------------------------------------------------- -->
<div class="row">
<div class="col-md-6 col-sm-12 col-xs-12  rodape-social text-center">

<div style="font-size: 10px; background-color:black;" class=" rodape text-white p-3">
      <p>
        
         <a href="mailto:luciano@lemm.pt"> <i class="fas fa-envelope"></i> &nbsp luciano@lemm.pt</a>
         <p>
         <a href="tel:964456930"><i class="fas fa-phone"></i> &nbsp telefone 96 445 69 30</a>
 
</div>
</div>






<div class="col-md-6 col-sm-12 col-xs-12 text-center">
    <br><br><small>admin</small><br>
    <p><a class="text-center h6 text-info" href="https://soli.lemm.pt/soli-admin/index.php">Área reservada</a></p>

    <!-- Formulário Login Discreto -->
    <div class="login-discreto">
        <!-- Botão "Entrar" discreto -->
        <div class="text-center mb-2">
            <button class="btn btn-link text-muted p-0" type="button" id="btn-mostrar-login">
                <small><i class="fas fa-sign-in-alt"></i> Entrar</small>
            </button>
        </div>

        <!-- Formulário (inicialmente oculto) -->
        <div class="formulario-login" id="formulario-login" style="display: none;">
            <div class="p-2 bg-light rounded border">
                <form action="?a=login" method="post">
                    <input type="text"
                        class="form-control form-control-sm mb-2"
                        name="text_numero"
                        placeholder="Número"
                        required>
                        
                    <div class="input-group input-group-sm mb-2">
                        <input type="password"
                            class="form-control"
                            name="text_senha"
                            placeholder="Palavra-passe"
                            required
                            id="text-codigo-mobile">
                        <div class="input-group-append">
                            <button class="btn btn-outline-secondary btn-sm" type="button" id="btn-ver-mobile">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                
                    <div class="text-center mb-2"> 
                        <a href="?a=recuperar_password" class="text-danger small">
                            <small>Esqueceu a palavra-passe?</small>
                        </a>
                    </div>
                    
                    <button class="btn btn-primary btn-sm btn-block">
                        <i class="fas fa-sign-in-alt mr-1"></i>Entrar
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.login-discreto {
    max-width: 200px;
    margin: 0 auto;
}

#btn-mostrar-login {
    text-decoration: none;
    border: none;
    background: none;
    cursor: pointer;
    font-size: 0.8rem;
    transition: all 0.3s ease;
}

#btn-mostrar-login:hover {
    color: #6c757d !important;
    text-decoration: underline;
}

.formulario-login {
    animation: fadeIn 0.3s ease-in-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const btnMostrar = document.getElementById('btn-mostrar-login');
    const formulario = document.getElementById('formulario-login');
    
    if(btnMostrar && formulario) {
        btnMostrar.addEventListener('click', function() {
            if(formulario.style.display === 'none') {
                formulario.style.display = 'block';
                this.innerHTML = '<small><i class="fas fa-times"></i> Fechar</small>';
            } else {
                formulario.style.display = 'none';
                this.innerHTML = '<small><i class="fas fa-sign-in-alt"></i> Entrar</small>';
            }
        });
    }
    
    // Toggle para mostrar/ocultar password (se necessário)
    const btnVerMobile = document.getElementById('btn-ver-mobile');
    const inputCodigoMobile = document.getElementById('text-codigo-mobile');
    
    if(btnVerMobile && inputCodigoMobile) {
        btnVerMobile.addEventListener('click', function() {
            const type = inputCodigoMobile.getAttribute('type') === 'password' ? 'text' : 'password';
            inputCodigoMobile.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
        });
    }
});
</script>
  
  </div>
  
</div>

<!-- =========================================rgb============================================================== -->



 <!-- =======JAVASCRIPT=============================-->
 <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" 
 integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN"
  crossorigin="anonymous"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js" 
integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" 
crossorigin="anonymous"></script>

<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" 
integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" 
crossorigin="anonymous"></script> 



<script src="inc/main.js"></script>

<script src="inc/datatables.min.js"></script>

</body>
</html>