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

        .table thead tr th {
            background-color: #1c70a2;
            color: #fff;
            text-align: center
        }

        @media (min-width:320px) and (max-width:640px) {
            label {
                line-height: 22px;
                margin-bottom: 3px;
            }

        }
    </style>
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
                            <div class="col-lg-12 mt-4">
                                <h5><b>Somali WaC [2016] </b> </h5>
                                <p>Somali web corpus, collected using SpiderLing in January 2016. The dataset is encoded in UTF-8 format, cleaned, and deduplicated.</p>
                            </div>
                            <div class="row mb-2">
                                <div class="col-md-4 mt-2">
                                    <table class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th colspan="2">Counts</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Tokens</td>
                                                <td>79,741,231</td>
                                            </tr>
                                            <tr>
                                                <td>Words</td>
                                                <td>71,871,585</td>
                                            </tr>
                                            <tr>
                                                <td>Sentences</td>
                                                <td>2,643,336</td>
                                            </tr>
                                            <tr>
                                                <td>Paragraphs</td>
                                                <td>1,937,758</td>
                                            </tr>
                                            <tr>
                                                <td>Documents</td>
                                                <td>385,338 </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-md-4 mt-2">
                                    <table class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th colspan="2">General info</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Corpus description</td>
                                                <td>Document</td>
                                            </tr>
                                            <tr>
                                                <td>Language</td>
                                                <td>Somali</td>
                                            </tr>
                                            <tr>
                                                <td>Encoding</td>
                                                <td>UTF-8</td>
                                            </tr>
                                            <tr>
                                                <td>Compiled</td>
                                                <td>12/16/2022 18:04:21</td>
                                            </tr>
                                            <tr>
                                                <td>Word sketch grammar </td>
                                                <td>Definition</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-md-4 mt-2">
                                    <table class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th colspan="2">Lexicon sizes</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>word</td>
                                                <td>1,399,350</td>
                                            </tr>
                                            <tr>
                                                <td>tag</td>
                                                <td>13</td>
                                            </tr>
                                            <tr>
                                                <td>lc</td>
                                                <td>1,159,063</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-12 col-12 mt-2">
                                    <h4><b>Structures and attributes:</b></h4>
                                </div>
                                <div class="col-md-4 mb-5">
                                    <table class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th colspan="2">Lexicon sizes</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td> doc</td>
                                                <td> 385,338</td>
                                            </tr>
                                            <tr>
                                                <td>p </td>
                                                <td>1,937,758</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include("includes/footer.php");?>
    <?php include("includes/js.php");?>

</body>

</html>