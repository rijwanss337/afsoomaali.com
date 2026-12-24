<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Afsoonmali.com</title>
    <?php include("includes/css.php");?> 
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
                            <div class="col-lg-8 form-group boxs">
                                <form action="#">
                                    <div class="row mb-0">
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
                                    <div class="row mb-0">
                                        <label class="col-md-2 mt-1">Simple Query:</label>
                                        <div class="col-md-6 mt-1">
                                            <input type="text" class="form-control"><a href="#"><u>Query types</u></a> &nbsp; <a href="#"><u>Context</u></a> &nbsp; <a href="#"><u>Text types</u></a>
                                        </div>
                                        <div class="col-md-3 mt-1">
                                            <button type="text" class="btn btn-success btn-sm">Make Concordance</button>
                                        </div>
                                    </div>


                                    <div class="row mb-1">
                                        <label class="col-md-2">Query Type:</label>
                                        <div class="col-md-9">
                                            <label class="radio-inline">
                                                <input type="radio" name="optradio" checked> simple
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" name="optradio"> phrase
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" name="optradio"> word
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" name="optradio"> character
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" name="optradio"> CQL
                                            </label>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-md-2">Phase :</label>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control">
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-md-2">Word Form :</label>
                                        <div class="col-md-6 col-8">
                                            <input type="text" class="form-control">
                                        </div>
                                        <div class="col-md-3 col-4 pl-0 pr-0">
                                            <small><label class="radio-inline f-12">
                                                    <input type="checkbox" name="optradio"> Match case
                                                </label></small>
                                        </div>
                                    </div>
                                    <div class="row mb-1">
                                        <label class="col-md-2">Character :</label>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control">
                                        </div>
                                    </div>
                                    <div class="row mb-0">
                                        <label class="col-md-2">CQL :</label>
                                        <div class="col-md-6">
                                            <input type="text" class="form-control"> <a href="#"><u>Tagset summary</u></a> &nbsp; <a href="#"><u>CQL Builder</u></a>
                                        </div>
                                        <div class="col-md-2" style="padding:5px;">
                                            <small>Default attribute:</small>
                                        </div>
                                        <div class="col-md-2">
                                            <select>
                                                <option>Word</option>
                                                <option>Tag</option>
                                                <option>lc = word (lowercase)</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="afsombg">
                                        <div class="row mb-1">
                                        <h3 class="col-md-12">Context :</h3>
                                    </div>
                                    <div class="row mb-1">
                                        <div class="col-md-6">
                                            <div class="row">
                                                <div class="col-md-12 mt-2">
                                                    <h5><b>Lemma filter</b></h5>
                                                </div>
                                            </div>
                                            <div class="row mb-1">
                                                <label class="col-md-3 col-12">Window :</label>
                                                <div class="col-md-4 col-5">
                                                    <select name="corpname" class="form-control">
                                                        <option value="left">Left</option>
                                                        <option value="Right">Right</option>
                                                        <option value="Both">Both</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3 col-3">
                                                    <select name="corpname" class="form-control">
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                        <option value="7">7</option>
                                                        <option value="10">10</option>
                                                        <option value="15">15</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-2 col-4" style="padding:5px;">
                                                    <small>tokens</small>
                                                </div>
                                            </div>
                                            <div class="row mb-0">
                                                <label class="col-md-3 col-4 mb-1">Lemma(s):</label>
                                                <div class="col-md-4 col-8 mb-1">
                                                    <input type="text" class="form-control">
                                                </div>
                                                <div class="col-md-3 col-6 mb-1">
                                                    <select name="corpname" class="form-control">
                                                        <option value="all">all</option>
                                                        <option value="any">any</option>
                                                        <option value="none">none</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-2 col-6" style="padding:5px;">
                                                    <small>Of these items</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="row">
                                                <div class="col-md-12 mt-2">
                                                    <h5><b>PoS filter</b></h5>
                                                </div>
                                            </div>
                                            <div class="row mb-1">
                                                <label class="col-md-3 col-12">Window :</label>
                                                <div class="col-md-4 col-5">
                                                    <select name="corpname" class="form-control">
                                                        <option value="left">Left</option>
                                                        <option value="Right">Right</option>
                                                        <option value="Both">Both</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3 col-3">
                                                    <select name="corpname" class="form-control">
                                                        <option value="1">1</option>
                                                        <option value="2">2</option>
                                                        <option value="3">3</option>
                                                        <option value="4">4</option>
                                                        <option value="5">5</option>
                                                        <option value="7">7</option>
                                                        <option value="10">10</option>
                                                        <option value="15">15</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-2 col-4" style="padding:5px;">
                                                    <small>tokens</small>
                                                </div>
                                            </div>
                                            <div class="row mb-0">
                                                <label class="col-md-3 col-2 mb-1">PoS:</label>
                                                <div class="col-md-4 col-10 mb-1">
                                                    <div class="multiple_choice">
                                                        <label for="ml_noun" class=""><input type="checkbox" name="fc_pos" value="noun" id="ml_noun">noun</label>
                                                        <label for="ml_pronoun" class=""><input type="checkbox" name="fc_pos" value="pronoun" id="ml_pronoun">pronoun</label>
                                                        <label for="ml_verb" class=""><input type="checkbox" name="fc_pos" value="verb" id="ml_verb">verb</label>
                                                        <label for="ml_adjective" class=""><input type="checkbox" name="fc_pos" value="adjective" id="ml_adjective">adjective</label>
                                                        <label for="ml_preposition" class=""><input type="checkbox" name="fc_pos" value="preposition" id="ml_preposition">preposition</label>
                                                        <label for="ml_conjunction"><input type="checkbox" name="fc_pos" value="conjunction" id="ml_conjunction">conjunction</label>
                                                        <label for="ml_adverb"><input type="checkbox" name="fc_pos" value="adverb" id="ml_adverb">adverb</label>
                                                        <label for="ml_numeral"><input type="checkbox" name="fc_pos" value="numeral" id="ml_numeral">numeral</label>
                                                        <label for="ml_interjection"><input type="checkbox" name="fc_pos" value="interjection" id="ml_interjection">interjection</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 col-5 mb-1">
                                                    <select name="corpname" class="form-control">
                                                        <option value="all">all</option>
                                                        <option value="any">any</option>
                                                        <option value="none">none</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-2 col-7" style="padding:5px;">
                                                    <small>Of these items</small>
                                                </div>
                                            </div>
                                        </div>
                                        </div>
                                        </div>
                                        <div class="afsombg"> 
                                        <div class="row mb-1">
                                            <h2 class="col-md-12">Text Types</h2>
                                        </div>
                                        <div class="row mb-1">
                                            <label class="col-md-2 col-4">Subcorpus:</label>
                                            <div class="col-md-6 col-8">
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
                                            <div class="col-md-4">
                                                <div class="dmboxs">
                                                    <h6 class="text-center"><b>1st domain (e.g. com)</b></h6>
                                                    <div class="">
                                                        <label class="radio-inline">
                                                            <input type="checkbox" name="optradio"> ae
                                                            <br /> <input type="checkbox" name="optradio"> co
                                                            <br /> <input type="checkbox" name="optradio"> com
                                                            <br /> <input type="checkbox" name="optradio"> cz
                                                            <br /> <input type="checkbox" name="optradio"> de
                                                            <br /> <input type="checkbox" name="optradio"> et
                                                            <br /> <input type="checkbox" name="optradio"> gov
                                                            <br /> <input type="checkbox" name="optradio"> in
                                                            <br /> <input type="checkbox" name="optradio"> info
                                                            <br /> <input type="checkbox" name="optradio"> it
                                                            <br /> <input type="checkbox" name="optradio"> me
                                                            <br /> <input type="checkbox" name="optradio"> net
                                                            <br /> <input type="checkbox" name="optradio"> nl
                                                            <br /> <input type="checkbox" name="optradio"> no
                                                            <br /> <input type="checkbox" name="optradio"> org
                                                            <br /> <input type="checkbox" name="optradio"> se
                                                            <br /> <input type="checkbox" name="optradio"> tl
                                                            <br /> <input type="checkbox" name="optradio"> uk
                                                            <br /> <input type="checkbox" name="optradio"> va  
                                                            <br /> <button type="button" class="btn btn-primary btn-sm">Select All</button>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="dmboxs">
                                                    <h6 class="text-center"><b>2nd domain (e.g. co.uk)</b></h6> <input type="text" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="dmboxs">
                                                    <h6 class="text-center"><b>Domain</b></h6> <input type="text" class="form-control">
                                                </div>
                                            </div>
                                        </div>
                                       <div class="row mb-1">
                                           <div class="col-md-3 col-7"> <button type="button" class="btn btn-success btn-sm">Make Concordance</button> </div>
                                           <div class="col-md-2 col-5">  <button type="button" class="btn btn-danger btn-sm">Clear All</button></div>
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