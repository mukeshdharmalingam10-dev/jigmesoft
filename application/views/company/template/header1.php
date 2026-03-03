<head lang="en" style="font-size: 0.9em">
<?php $ArrProfileInfo = fnGetUserLoggedInfo(1);
$ArrCompanyRes = $this->companymodel->fnGetCompanyInfo($ArrProfileInfo['companyid']);
$subscriber_detail =$this->companymodel->subscriber_detail($ArrProfileInfo['subscriber_id']);

$VarDesignation = '';
// if(!empty($ArrProfileInfo['desgnid'])) {
//     $ObjDesignation = $this->companymodel->headerUserDesignation($ArrProfileInfo['desgnid']);
//     $VarDesignation = @$ObjDesignation->desgn;
// }
if(!empty($ArrProfileInfo['id'])) {
    $ObjDesignation = $this->companymodel->headerUserDesignationNew($ArrProfileInfo['id']);
    $VarDesignation = @$ObjDesignation->designation;
}
?>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, height=device-height, initial-scale=1">
    <title><?php echo COMPANYNAME ?></title>
    
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/ace/node_modules/bootstrap/dist/css/bootstrap.css">

    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" />

    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600&display=swap">

    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/ace/node_modules/@fortawesome/fontawesome-free/css/fontawesome.css">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/ace/node_modules/@fortawesome/fontawesome-free/css/regular.css">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/ace/node_modules/@fortawesome/fontawesome-free/css/brands.css">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/ace/node_modules/@fortawesome/fontawesome-free/css/solid.css">

    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/ace/dist/css/ace-font.css">
    <!-- ace.css -->
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/ace/dist/css/ace.css">
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/ace/dist/css/ace-themes.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/uploadfile-order.css"/>
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/custom.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/v/dt/dt-1.10.23/datatables.min.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css" />
    <style>
        .f-16{
            font-size: 16px;
        }
        .f-14{
            font-size: 14px;
        }
        .f-13{
            font-size: 13px;
        }
        .f-12{
            font-size: 12px;
        }
        .text-royal-blue {
            font-weight: 600;
             /*color: #022B61 !important; */
             color: #0036ae !important; 
            /*color: #000000 !important;*/
        }
        .swal2-title {
            font-size: 20px !important;
        }
        .nav-tabs .btn.active {
            font-weight: 400;
        }
        /*@media (min-width: 1200px) {
            .navbar-white .navbar-inner {
                border-bottom-color: #e6eaed !important;
            }
        }*/
        @media (max-width: 999px) {
            .d-xl-none_custom {
                display: block !important;
            }
        }
        @media (min-width: 1000px) {
            .d-xl-none_custom {
                display: none !important;
            }
        }

        #infobox-row {
            box-shadow: 0 0 0.25rem rgba(0, 0, 0, 0.075);
            border-radius: 0.25rem;
            overflow: hidden;
        }

        @media (max-width: 991.98px) {
            #infobox-row {
                box-shadow: none;
                border-radius: 0;
            }

            #infobox-row div[role=button] {
                border-width: 0 !important;
                border-radius: 0.25rem;
                box-shadow: 0 0 0.25rem rgba(0, 0, 0, 0.075);
            }
        }
        .user-image {
    width: 35px;
    margin-top: -7px;
    margin-left: 10px;
    height: 35px;
    border-radius:50%;
        }
    </style>
    <!-- overlayScrollbars -->
    <script src="<?php echo base_url(); ?>assets/js/new/jquery.min.js"></script>
    <script>
        var base_path     = '<?php echo base_url();?>';
        var GlbCAdminFdr  = '<?php echo CNFCADMIN;?>';
        var GlbCompanyFdr = '<?php echo CNFCOMPANY;?>';
    </script>
<style>
    .bg-lg{background-color: #b0efb0 !important; }
    .bg-red{background-color: #ef5454 !important; }
    .hide{display:none !important}
    .no-border{border:0 !important}
    .no-padding{padding:0 !important}
    .no-margin{margin:0 !important}
    .no-shadow{box-shadow:none!important}
    .nav{
        margin-left:auto !important;
        font-size: 14px !important;
        font-family: "Helvetica Neue",Helvetica,Arial;
    }
    .navbar-blue-royal {
        background-color: #022B61;
    }
    .sidebar-white .nav > .nav-item > .nav-link:hover > .nav-icon {
        color: #498ac4;
    }
    .sidebar.sidebar-h .nav-fill .nav-item {
        font-size: small;
    }
    .sidebar .submenu .nav-link {
        min-height: 1.6rem !important;
        background-color: #ebecec;
        color: #022B61;
    }
    .sidebar .submenu .nav-link:hover {
        background-color: #c2c0c0;
        color: #011532;
        list-style-type: none;
        list-style: unset !important;
        list-style-position: outside;
    }
    .sidebar.sidebar-h {
        height: 33% !important;
    }
    .sidebar .nav > .nav-item > .nav-link {
        color: #022B61 !important;
        min-height: 35px;
        background-color: #ebecec;
        font-family: "Helvetica Neue",Helvetica,Arial;
        font-size: 13px !important;
        font-weight: 400 !important;
    }
    .sidebar.sidebar-h .nav > .nav-item > .submenu {
        min-width: 15em !important;
    }
</style>

</head>
<body>
<div class="body-container">
<nav class="navbar navbar-sm navbar-fixed-xl navbar-expand-lg navbar-blue-royal">

    <div class="navbar-inner">
        <!--<div class="container container-plus">-->
        <div class="navbar-intro justify-content-xl-between">
            <button type="button" class="btn btn-burger burger-arrowed static collapsed ml-2 d-flex d-xl-none_custom" data-toggle-mobile="sidebar" data-target="#sidebar" aria-controls="sidebar" aria-expanded="false" aria-label="Toggle sidebar">
                <span class="bars"></span>
            </button><!-- mobile sidebar toggler button -->
            <div class="navbar-content flex-grow-0 ml-4 text-white nav_items">
                 |<span class="px-2 text-center">AZIBO INFOTECH PRIVATE LIMITED</span>|
            </div>
            <!--<a class="navbar-brand text-white" href="#">-->
            <!--    <img src="<?php echo base_url(); ?>assets/users/img/logo.png" alt="AdminLTE Logo" class="hide brand-image img-circle elevation-3" style="width: 25%;">-->
            <!--    <span style="position: relative;border: 2px solid white;border-radius: 34px;padding: 1px 21px;background: #022B61;top: 30px;">JIGME</span>-->
            <!--</a><!-- /.navbar-brand -->-->

            <button type="button" class="btn btn-burger mr-2 d-none d-xl-flex hide" data-toggle="sidebar" data-target="#sidebar" aria-controls="sidebar" aria-expanded="true" aria-label="Toggle sidebar">
                <span class="bars"></span>
            </button>
        </div><!-- /.navbar-intro -->
        <!--<div class="navbar-content text-whitev nav_items">-->
        <!--    |<span class="px-2 text-center"><?= @$ArrCompanyRes[0]['companyname'] ?></span>|-->
        <!--</div>-->
        <!-- .navbar-content -->
        <!-- mobile #navbarMenu toggler button -->
         
        <button class="navbar-toggler ml-1 mr-2 px-1" type="button" data-toggle="collapse" data-target="#navbarMenu" aria-controls="navbarMenu" aria-expanded="false" aria-label="Toggle navbar menu">
            <span class="pos-rel">
                <img class="border-2 brc-white-tp1 radius-round" width="36"
                     src="<?php echo base_url()?>assets/img/avatar6.jpg" alt="Jason's Photo">
                  <span class="bgc-warning radius-round border-2 brc-white p-1 position-tr mr-n1px mt-n1px"></span>
            </span>
        </button>
        <div class="navbar-content flex-grow-0 ml-auto text-white nav_items">
            <span style="padding: 20px; float: left;font-size:14px; display: inline-flex" class="badge-royal-blue">|<span class="pl-4 pr-4"> <?php echo $subscriber_detail->companyname; ?></span>|</span>
      
            <div class=" mx-lg-2">
                |<span class="px-2">
                        <?php
                        if (isset($ArrProfileInfo['usertype'])) {
                            $ArrUt = unserialize(ARRUSERTYPE);
                            echo $ArrUt[$ArrProfileInfo['usertype']].(!empty($ArrProfileInfo['dept_usercount'])?' - '.$ArrProfileInfo['dept_usercount']:'');
                        }
                        ?>
                  </span>|<span class="px-2"><?= @$ArrProfileInfo['name']; ?></span>|
                  
            </div>
        </div>
        <div class="navbar-menu collapse navbar-collapse navbar-backdrop pl-0" id="navbarMenu">

            <div class="navbar-nav pl-0 pr-0">
                <ul class="nav pl-0">
                    <li class="nav-item dropdown dropdown-mega   flex-grow-0 ml-auto pl-0 text-white">
                        <a class="pl-0 nav-link nav_items dropdown-toggle text-white" href="#" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                            <i class="fa fa-list-alt d-lg-none"></i>
                            <span class="pl-0 pr-2 "><?= $VarDesignation?></span>|
                          
                        </a>
                        
                    </li>

                   
                    <!-- /.nav-item:last -->

                </ul><!-- /.navbar-nav menu -->
                
            </div><!-- /.navbar-nav -->
            <div class="navbar-menu collapse navbar-collapse navbar-backdrop pl-0" id="navbarMenu">

            <div class="navbar-nav pl-0 pr-0">
                <ul class="nav pl-0">
                    <li class="nav-item dropdown dropdown-mega   flex-grow-0 ml-auto pl-0 text-white">
                        <a class="pl-0 nav-link nav_items dropdown-toggle text-white" href="#" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false" style="padding : 0px 10px 0px 0px!important">
                            
                        <?php
                        if (@$ArrProfileInfo['pimg'] <> '') { ?>
                            <img src="<?php echo base_url(); ?>uploads/employee/profile/<?php echo @$ArrProfileInfo['pimg'] ?>"
                                 class="user-image" alt="User Image">
                        <?php }
                        else { ?>
                            <img src="<?php echo base_url(); ?>assets/img/avatar5.png" class="user-image" style="margin-right: 15px; float: none !important;"
                                 alt="User Image">
                        <?php } ?>

                        <span class="hidden-xs" style="padding-right: 2px">


                        </span>
                           
                        </a>

                         <ul class="dropdown-menu" style="width: 22%; right: 10px; left: auto; font-size: 12px; padding: 5px 0px 0px 0px"  >
                        <li class="user-body userprofile" style="padding: 12px; gap: 8px; width: auto;text-align: center;">
                            <div class="text-center font-12" onclick="navigateto('<?php echo base_url('profile/view') ?>')">User
                            Profile</div>
                        </li>
                        <!-- Menu Footer-->
                     <li class="user-footer" >
    <div style="display: flex; justify-content: space-between; width: 100%; background-color: #f9f9f9; padding: 10px">
        <a href="<?php echo base_url('profile/changepassword/') ?>" 
           class="btn btn-default btn-royal-blue btn-flat" style="font-size: 12px !important;">Change Password</a>

        <a href="<?php echo base_url() ?>login/signout/" 
           class="btn btn-default btn-royal-blue btn-flat" style="font-size: 12px !important;">Sign out</a>
    </div>
</li>
                    </ul>
                        
                    </li>

                   
                    <!-- /.nav-item:last -->

                </ul><!-- /.navbar-nav menu -->
            </div>

        </div><!-- /#navbarMenu -->
        <!--</div>-->
    </div><!-- /.navbar-inner -->

</nav>



    
<div class="main-container bgc-white">
    <div role="main" class="main-content">
        <div class="page-content p-1">
            <style>

               
   .user-body{
        border: 4px solid #fff!important;
        border-bottom-right-radius:4px!important;
        border-bottom-left-radius:4px!important;
        border-top-right-radius:4px!important;
        border-top-left-radius:4px!important;
     }
    .user-body:hover{
    background-color: #f9f9f9!important;
    }
    .userprofile{
        color: #022B61!important;
        background-color:#ebecec;
    }
    .userprofile:hover{
        color: #fff!important;
        background-color: #022B61!important;
    }
    .profile_how:hover{
        background-color: #022B61 !important;
    }
    .nav .open > a, .nav .open > a:focus, .nav .open > a:hover {
        background-color: #022B61;
        color: #ffffff;
        border-color: #337ab7;
    }
    .navbar-blue-royal {
        background-color: #022B61;
    }
    .user-footer{
         border-left:4px solid #fff!important;
         border-right:4px solid #fff!important;
         border-bottom:4px solid #fff!important;
     }

   
    .sidebar .submenu .nav-link {
        padding: 6px;
        font-size: 13px !important;
        font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
    }
    .sidebar .nav > .nav-item > .submenu > .submenu-inner {
        padding-top: 0.30rem;
        padding-bottom: 0.30rem;
    }

    .body-container > .navbar .navbar-intro {
        width: 16rem;
    }
    .navbar-intro {
        display: -ms-flexbox;
        display: flex;
        -ms-flex-align: center;
        align-items: center;
        height: 100%;
    }
    @media (min-width: 1200px)
        .justify-content-xl-between {
            -ms-flex-pack: justify !important;
            justify-content: space-between !important;
        }
        *, *::before, *::after {
            box-sizing: border-box;
        }
        .navbar-inner {
            height: inherit;
            width: 100%;
            display: -ms-flexbox;
            display: flex;
            -ms-flex-pack: justify;
            justify-content: space-between;
            background-color: inherit;
            visibility: visible;
        }
        .navbar {
            padding: 0;
            -ms-flex: 0 0 auto;
            flex: 0 0 auto;
            height: 4.5rem;
            height: var(--navbar-height);
            visibility: hidden;
            z-index: 1022;
        }
        body {
            overflow-x: hidden;
            background-color: #e4e6e9;
            color: #022b61;
            font-size: 13px !important;
        }
        .form-control {
            color: #00050b;
            font-size: 13px;
        }
        select.form-control {
            padding-left: 0.55rem;
            padding-right: 0.75rem;
        }
        html, body {
            height: 100%;
            font-family: "Helvetica Neue",Helvetica,Arial;
        }
    .nav_items{
        font-size: 14px !important;
        font-family: "Helvetica Neue",Helvetica,Arial;
        font-weight: 400 !important;
        color: white !important;
    }
    .navbar{
        height: 58px !important;
    }
        .btn-royal-blue-submit{
            background-color: #008bfe;
            color: white;
            border-color: #008bfe;
            font-weight: 600 !important;
        }
        .btn-royal-blue-submit:hover{
            background-color: #055ee1;
            border-color: #055ee1;
            color: white;
        }
        .bgc-gray{
            background-color: #f7f7f7;
        }
        .btn-royal-blue {
            color: #022B61;
            background-color: #ebecec;
            border-color: #D0D1D1;
            transition:none !important;
        }
        .btn-royal-blue:hover {
            color: #fff;
            background-color: #011b3e;
            border-color: #00142f;
        }
        .btn-upload{
            color: white;
            font-weight: 600 !important;
            background-color: #ff9900;
            border-color: #ff9900;
        }

        .btn-upload:hover{
            color: white;
            background-color: #f79000;
            border-color: #f79000;
        }
</style>


