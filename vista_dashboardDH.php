<?php include('header.php');?>
<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Dashboard DH</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Marketing</a></li>
                            <li class="breadcrumb-item active">Dashboard DH</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title -->

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body border border-dashed border-end-0 border-start-0">
                        <iframe src="https://datahunter.cl/sistema/sistema/dashboard_v3_ext_dash_deisa.php" width="100%" border="0" frameborder="0" style="height:120vh;"></iframe>
                    </div>
                </div> 
            </div>       
        </div>

    </div>
    <!-- container-fluid -->
</div>
<?php include('footer.php');?>

<script>
$("#Marketing").addClass("show");
$("#menu_dashboardDH").addClass("active");
$("#menu_Marketing").addClass("active");
$("#menu_Marketing").attr("aria-expanded", "true");    
</script>        