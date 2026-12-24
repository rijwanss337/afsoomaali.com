<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Afsoonmali.com</title>
    <?php include("includes/css.php");?>
    <style>
        label {
            line-height: 12px;
            padding-top: 10px;
        }

        @media (min-width:320px) and (max-width:640px) {
            label {
                line-height: 22px;
                margin-bottom: 3px;
            }

        }
    </style> 
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.5/css/dataTables.bootstrap5.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.7/css/responsive.bootstrap5.css">
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.5/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.3.5/js/dataTables.bootstrap5.js"></script>
    <script src="https://cdn.datatables.net/responsive/3.0.7/js/dataTables.responsive.js"></script>
    <script src="https://cdn.datatables.net/responsive/3.0.7/js/responsive.bootstrap5.js"></script>
</head>

<body class="body">
    <?php include("includes/header.php");?>
    <div class="user-area bg-2 py-100">
        <div class="container">
            <div class="row">
                <div class="col-lg-2">
                    <?php include("includes/left-menu.php");?>
                </div>
                <div class="col-lg-10">
                    <div class="user-wrapper">
                        <div class="row">
                            <div class="col-lg-12 form-group boxs">
                                <form action="#">
                                    <h5><b>My Background Jobs</b> </h5>
                                    <div class="row mb-1">
                                        <label class="col-md-4 col-6">Auto-reload every 10 seconds:</label>
                                        <div class="col-md-2 col-6">
                                            <input type="checkbox" class=""><u><a href="#"> (Reload Now)</a></u>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-md-4 col-6">Show completed jobs:</label>
                                        <div class="col-md-2 col-6">
                                            <input type="checkbox" class="">
                                        </div>
                                    </div>
                                    <hr/>
                                    <div class="row mb-1">
                                        <table id="example" class="table table-striped nowrap table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Id</th>
                                                    <th>Corpus</th>
                                                    <th>Description</th>
                                                    <th>User</th>
                                                    <th>Started</th>
                                                    <th>Estimation</th>
                                                    <th>Status</th>
                                                    <th>Progress</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                               <!-- <tr>
                                                    <td colspan="8"> No Data Available in table</td>
                                                </tr>-->
                                                <tr>
                                                    <td>AFSM101 </td>
                                                    <td> </td>
                                                    <td> </td>
                                                    <td> </td>
                                                    <td> </td>
                                                    <td> </td>
                                                    <td> </td>
                                                    <td> </td>
                                                </tr>
                                                <tr>
                                                    <td>AFSM102 </td>
                                                    <td> </td>
                                                    <td> </td>
                                                    <td> </td>
                                                    <td> </td>
                                                    <td> </td>
                                                    <td> </td>
                                                    <td> </td>
                                                </tr>
                                                <tr>
                                                    <td>AFSM103</td>
                                                    <td> </td>
                                                    <td> </td>
                                                    <td> </td>
                                                    <td> </td>
                                                    <td> </td>
                                                    <td> </td>
                                                    <td> </td>
                                                </tr>
                                                <tr>
                                                    <td>AFSM104 </td>
                                                    <td> </td>
                                                    <td> </td>
                                                    <td> </td>
                                                    <td> </td>
                                                    <td> </td>
                                                    <td> </td>
                                                    <td> </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </form>
<p><br/></p>
<p><br/></p>
<p><br/></p>
<p><br/></p>
<p><br/></p> 
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include("includes/footer.php");?>
    <?php include("includes/js.php");?>
    <script>
        new DataTable('#example', {
            responsive: true
        });
    </script>
</body>

</html>