<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Afsoonmali.com</title>
    <?php include("includes/css.php");?>
    <style>
        .multiple_choice {
            padding: 5px;
            height: 130px;
        }

        label {
            line-height: 12px;
            padding-top: 10px;
        }

        @media (min-width:320px) and (max-width:640px) {
            label {
                line-height: 22px;
                margin-bottom: 3px;
            }

            .afsombg label {
                font-size: 12px;
                line-height: 14px;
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
                            <div class="col-lg-9 form-group boxs">
                                <form action="#">
                                    <div class="row mb-1">
                                        <label class="col-md-2">Corpus :</label>
                                        <div class="col-md-8">
                                            <select name="corpname" class="form-control">
                                                <option value="am_wic">Amharic WIC Corpus</option>
                                                <option value="amwac17">Amharic Web 2013-17 (amWaC17)</option>
                                                <option value="czech_norwegian_opus__czech">Czech-Norwegian Parallel Corpus, Czech</option>
                                                <option value="czech_norwegian_opus__norwegian">Czech-Norwegian Parallel Corpus, Norwegian</option>
                                                <option value="cztenten16_0">Czech Web (czTenTen16) [2016, 2015]</option>
                                                <option value="notenten15_4_bokmal">Norwegian Web 2015 (Bokmål)</option>
                                                <option value="notenten15_4_nynorsk">Norwegian Web 2015 (Nynorsk)</option>
                                                <option value="or_spoken">Oromo spoken (Text Laboratory, University of Oslo)</option>
                                                <option value="orwac16">Oromo WaC [2016]</option>
                                                <option value="sowac16" selected="selected">Somali WaC [2016]</option>
                                                <option value="tiwac16">Tigrinya WaC [2016]</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-md-2">Lemma:</label>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control">
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col-md-2" style="padding:5px;">
                                            Part of speech:
                                        </div>
                                        <div class="col-md-4">
                                            <select>
                                                <option value="">auto</option>
                                                <option value="===ALL===">all</option>
                                                <option value="-j">adjective</option>
                                                <option value="-a">adverb</option>
                                                <option value="-c">conjunction</option>
                                                <option value="-n">noun</option>
                                                <option value="-i">preposition</option>
                                                <option value="-d">pronoun</option>
                                                <option value="-v">verb</option>
                                            </select>
                                            <a href="#"><u>Advanced options</u></a>
                                        </div>
                                    </div>
                                    <div class="afsombg">
                                        <div class="row mb-1">
                                            <h2 class="col-md-12">Advanced options</h2>
                                        </div>
                                        <div class="row mb-1">
                                            <label class="col-md-4 col-6">Maximum number of items:</label>
                                            <div class="col-md-4 col-6">
                                                <input type="text" class="form-control">
                                            </div>
                                            </div>
                                         <div class="row mb-1">
                                            <label class="col-md-4 col-6 text-right">Minimum Score:</label>
                                            <div class="col-md-4 col-6">
                                                <input type="text" class="form-control">
                                            </div>
                                        </div>

                                        <div class="row mb-1">
                                            <label class="col-md-4 col-6">Headword in word cloud:</label>
                                            <div class="col-md-2 col-6">
                                                <input type="checkbox" class="">
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <label class="col-md-4 col-6">Cluster items:</label>
                                            <div class="col-md-2 col-6">
                                                <input type="checkbox" class="">
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <label class="col-md-4 col-6">Minimum similarity between cluster items:</label>
                                            <div class="col-md-2 col-6">
                                                <input type="text" class="form-control">
                                            </div>
                                        </div>

                                        <div class="row mb-1 mt-2">
                                            <div class="col-md-3 col-7"> <button type="button" class="btn btn-info btn-sm">Show Similar Words</button> </div>
                                            <div class="col-md-2 col-5"> <button type="button" class="btn btn-success btn-sm">Save Options</button></div>
                                        </div>
                                    </div>

                                </form>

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