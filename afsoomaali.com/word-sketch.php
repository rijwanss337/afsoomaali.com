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
                                        <div class="col-md-9">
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
                                            <label class="col-md-4 col-4">Subcorpus:</label>
                                            <div class="col-md-5 col-8">
                                                <select name="usesubcorp">
                                                    <option value="">None (whole corpus)</option>
                                                    <optgroup label="Preloaded subcorpora">
                                                        <option>Web_2013</option>
                                                        <option>Web_2015</option>
                                                        <option>Web_2016</option>
                                                        <option>Web_2017</option>
                                                        <option>Web_Domain_.et_Ethiopia</option>
                                                        <option>Wikipedia_2017</option>
                                                    </optgroup>
                                                </select>
                                            </div>
                                            <div class="col-md-3 col-12 text-right">
                                                <a href="#"><u>Info</u></a> &nbsp; <a href="#"><u>Create New</u></a>
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <label class="col-md-4 col-6">Minimum frequency:</label>
                                            <div class="col-md-2 col-6">
                                                <input type="text" class="form-control">
                                            </div>
                                            <label class="col-md-3 col-6 text-right">Minimum Score:</label>
                                            <div class="col-md-2 col-6">
                                                <input type="text" class="form-control">
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <label class="col-md-4 col-6">Maximum number of items in a grammatical relation:</label>
                                            <div class="col-md-2 col-6">
                                                <input type="text" class="form-control">
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <label class="col-md-4 col-5">Sort collocations according to:</label>
                                            <div class="col-md-6 col-7">
                                                <label class="radio-inline">
                                                    <input type="radio" name="optradio" checked> Score
                                                </label>
                                                <label class="radio-inline">
                                                    <input type="radio" name="optradio"> Raw Frequency
                                                </label>
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <label class="col-md-4 col-6">Show lemma coverage:</label>
                                            <div class="col-md-2 col-6">
                                                <input type="checkbox" class="">
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <label class="col-md-4 col-6">Show longest-commonest match:</label>
                                            <div class="col-md-2 col-6">
                                                <input type="checkbox" class="" checked>
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <label class="col-md-4 col-6">Cluster collocations:</label>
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
                                        <div class="row mb-1">
                                            <label class="col-md-4 col-6">Structure word sketch by gramrels:</label>
                                            <div class="col-md-2 col-6">
                                                <input type="checkbox" class="" checked>
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <label class="col-md-4 col-6">Minimum score for unary relations:</label>
                                            <div class="col-md-2 col-6">
                                                <input type="text" class="form-control">
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <label class="col-md-4 col-6">Minimum frequency for multiword word sketch links:</label>
                                            <div class="col-md-2 col-6">
                                                <input type="text" class="form-control">
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <label class="col-md-4 col-6">Number of gramrel columns</label>
                                            <div class="col-md-2 col-6">
                                                <input type="text" class="form-control">
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <label class="col-md-3 col-7">Select gramrels</label>
                                            <label class="col-md-1 col-3"><input type="checkbox" class="">All</label>
                                        </div>
                                        <div class="row mb-1">
                                            <div class="col-md-3 col-12 mb-1 multiple_choice">
                                                <label for="ml_noun" class=""><input type="checkbox" name="fc_pos" value="noun" id="ml_noun">X and/or ...</label>
                                                <label for="ml_pronoun" class=""><input type="checkbox" name="fc_pos" value="pronoun" id="ml_pronoun">adjectives modified by X</label>
                                                <label for="ml_verb" class=""><input type="checkbox" name="fc_pos" value="verb" id="ml_verb">objects of X</label>
                                                <label for="ml_adjective" class=""><input type="checkbox" name="fc_pos" value="adjective" id="ml_adjective">subjects of "be X" </label>
                                            </div>
                                            <div class="col-md-3 col-12 mb-1 multiple_choice">
                                                <label for="ml_noun" class=""><input type="checkbox" name="fc_pos" value="noun" id="ml_noun">X is ...</label>
                                                <label for="ml_pronoun" class=""><input type="checkbox" name="fc_pos" value="pronoun" id="ml_pronoun">adverbs modified by X</label>
                                                <label for="ml_verb" class=""><input type="checkbox" name="fc_pos" value="verb" id="ml_verb">pronominal objects of X</label>
                                                <label for="ml_adjective" class=""><input type="checkbox" name="fc_pos" value="adjective" id="ml_adjective">verbs modified by X </label>
                                            </div>
                                            <div class="col-md-3 col-12 mb-1 multiple_choice">
                                                <label for="ml_noun" class=""><input type="checkbox" name="fc_pos" value="noun" id="ml_noun">X is a ...</label>
                                                <label for="ml_pronoun" class=""><input type="checkbox" name="fc_pos" value="pronoun" id="ml_pronoun">modified by X</label>
                                                <label for="ml_verb" class=""><input type="checkbox" name="fc_pos" value="verb" id="ml_verb">pronominal subjects of X</label>
                                                <label for="ml_adjective" class=""><input type="checkbox" name="fc_pos" value="adjective" id="ml_adjective">verbs with X as object</label>
                                            </div>
                                            <div class="col-md-3 col-12 mb-1 multiple_choice">
                                                <label for="ml_noun" class=""><input type="checkbox" name="fc_pos" value="noun" id="ml_noun">... is a X</label>
                                                <label for="ml_pronoun" class=""><input type="checkbox" name="fc_pos" value="pronoun" id="ml_pronoun">nouns modified by X</label>
                                                <label for="ml_verb" class=""><input type="checkbox" name="fc_pos" value="verb" id="ml_verb">subjects of X</label>
                                                <label for="ml_adjective" class=""><input type="checkbox" name="fc_pos" value="adjective" id="ml_adjective">verbs with X as subject</label>
                                            </div>
                                        </div>
                                        <div class="afsombg mb-1">
                                            <div class="row">
                                                <h2 class="col-md-12">Bilingual word sketch</h2>
                                            </div>
                                            <div class="row mb-1">
                                                <label class="col-md-2">Corpus :</label>
                                                <div class="col-md-8">
                                                    <select name="corpnames" class="form-control">
                                                        <option>None </option>
                                                        <option>Amharic WIC Corpus </option>
                                                        <option>Amharic Web 2013-17 (amWaC17)</option>
                                                        <option>Czech-Norwegian Parallel Corpus, Czech</option>
                                                        <option>Czech-Norwegian Parallel Corpus, Norwegian</option>
                                                        <option>Czech Web (czTenTen16) [2016, 2015]</option>
                                                        <option>Norwegian Web 2015 (Bokmål)</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row mb-1">
                                                <label class="col-md-2">Lemma:</label>
                                                <div class="col-md-8">
                                                    <input type="text" class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <div class="col-md-3 col-7"> <button type="button" class="btn btn-info btn-sm">Show Word Sketch</button> </div>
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
        <?php include("includes/footer.php");?>
        <?php include("includes/js.php");?>
</body>

</html>