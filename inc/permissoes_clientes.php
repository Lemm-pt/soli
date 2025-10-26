<?php

   //permissões

   return [

       [  //permissao 0 
          'permissao'     =>   '<i class="fas fa-user-cog h1 text-success"></i> &nbsp Administrador',
          'sumario'       =>   'Administra todo o sistema'
       ],

       [  //permissao 1
        'permissao'     =>   '<i class="fas fa-user-tie h1 text-primary"></i> &nbsp Gerente de produção',
        'sumario'       =>   'Adiciona, edita e remove dados de outros colaboradores e valores dos parâmetros, gere o  histórico e tem acesso ao back-end'
       ],

       [  //permissao 2
        'permissao'     =>   '<i class="fas fa-user-graduate h1 text-warning"></i> &nbsp Chefe de produção',
        'sumario'       =>   'Adiciona e edita colaboradores, respectivas permissões e cargos, tem acesso mas não gere o histórico.'
       ],

       [  //permissao 3
         'permissao'     =>   '<i class="fas fa-user-tag h1" style="color:#663300"></i> &nbsp Team leader',
         'sumario'       =>   'Adiciona e edita parâmetros das ordens de fabrico'
        ],


        [  //permissao 4
         'permissao'     =>   '<i class="fas fa-user-check h1" style="color:#ffff00"></i> &nbsp Operador Trefiladoras',
         'sumario'       =>   'Consulta e edita parâmetros das ordens de fabrico das trefiladoras, tem acesso aos pedidos de transporte de cargas.'
        ],

        [  //permissao 5
         'permissao'     =>   '<i class="fas fa-user-check h1" style="color:#2344ff"></i> &nbsp Operador Cableadoras Núcleos',
         'sumario'       =>   'Consulta e edita parâmetros das ordens de fabrico das Cableadoras, tem acesso aos pedidos de transporte de cargas.'
        ],

        [  //permissao 6
         'permissao'     =>   '<i class="fas fa-user-check h1" style="color:#006500"></i> &nbsp Operador Cableadoras isolados',
         'sumario'       =>    'Consulta e edita parâmetros das ordens de fabrico das Cableadoras dos isolados, tem acesso aos pedidos de transporte de cargas.'
        ],

        [  //permissao 7
         'permissao'     =>   '<i class="fas fa-user-check h1" style="color:violet"></i> &nbsp Operador isolados',
         'sumario'       =>    'Consulta e edita parâmetros das ordens de fabrico das Cableadoras dos isolados, tem acesso aos pedidos de transporte de cargas.'
        ],

        [  //permissao 8
         'permissao'     =>   '<i class="fas fa-user h1" style="color:white"></i> &nbsp Ajudante',
         'sumario'       =>   'Apenas consulta ordens de fabrico, tem acesso e edita o seu perfil'
        ],

        [  //permissao 9
         'permissao'     =>   '<i class="fas fa-people-carry h1" style="color:#ff0000"></i> &nbsp Empilhadorista',
         'sumario'       =>   'Tem acesso aos pedidos de tranporte de cargas'
        ]

   ];

?>