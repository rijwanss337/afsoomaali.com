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
                                        <label class="col-md-3">Corpus :</label>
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
                                        <label class="col-md-3 col-4">Subcorpus:</label>
                                        <div class="col-md-6 col-8"><select>
    <option value="">None (whole corpus)</option>
         <option>Web_2013</option>
        <option>Web_2015</option>
        <option>Web_2016</option>
        <option>Web_2017</option>
        <option>Web_Domain_.et_Ethiopia</option>
        <option>Wikipedia_2017</option> 
    </select>
                                        </div>
                                        <div class="col-md-1 col-4"></div>
                                        <div class="col-md-2 col-8">
                                            <a href="#"><u>Info</u></a> <a href="#"><u>Create New</u></a>
                                        </div>
                                        </div>
                                         <div class="row mb-1">
                                        <label class="col-md-3">Search Attributes :</label>
                                        <div class="col-md-8">
                                            <select name="wlattr">
  <optgroup label="Positional attributes">
    <option value="word">word</option>
    <option value="tag">tag</option>
    <option value="lc">word (lowercase)</option>
  </optgroup>
    <optgroup label="Word sketch">
    <option value="ws_collocations">collocations</option>
    </optgroup>
  <optgroup label="Text types">
    <option value="doc.t2ld">Second level domain</option>
    <option value="doc.tld">Top level domain</option>
    <option value="doc.urldomain">Domain</option>
    <option value="doc.url">doc.url</option>
    <option value="doc.length">doc.length</option>
    <option value="doc.crawl_date">doc.crawl_date</option>
    <option value="doc.lang_diff">doc.lang_diff</option>
    <option value="doc.wordcount">doc.wordcount</option>
    <option value="p.heading">p.heading</option>
  </optgroup>
  </select>
                                        </div>
                                    </div>
                                     <div class="row mb-0">
                                            <label class="col-md-3 col-12"></label>
                                            <div class="col-md-4 col-12">
                                                <input type="checkbox" class="">  use n-grams. Value of n: from
                                            </div>
                                         <div class="col-md-1 col-4">
                                            <select name="corpname" class="form-control">
                                                <option>2</option>
                                                <option>3</option>
                                                <option>4</option>
                                                <option>5</option>
                                             </select>
                                        </div>
                                         <div class="col-md-1 col-2">
                                            To
                                        </div>
                                         <div class="col-md-1 col-4">
                                            <select name="corpname" class="form-control">
                                                <option>2</option>
                                                <option>3</option>
                                                <option>4</option>
                                                <option>5</option>
                                             </select>
                                        </div>
                                    </div>
                                      <div class="row mb-1">
                                            <label class="col-md-3 col-12"></label>
                                            <div class="col-md-4 col-12">
                                                <input type="checkbox" class=""> hide/nest sub-n-grams
                                            </div>
                                    </div>                                         
                                    
                                    <div class="afsombg">
                                        <div class="row mb-1">
                                            <h2 class="col-md-12">Filter options:</h2>
                                        </div>
                                        <div class="row mb-1">
                                            <label class="col-md-4 col-6">Filter word list by:	Regular expression:</label>
                                            <div class="col-md-6 col-6">
                                               <input type="text" class="form-control">
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <label class="col-md-4 col-6">Minimum frequency:</label>
                                            <div class="col-md-3 col-6">
                                                <input type="text" class="form-control">
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <label class="col-md-4 col-6 text-right">Maximum frequency:</label>
                                            <div class="col-md-3 col-6">
                                                <input type="text" class="form-control">
                                            </div>
                                            <label class="col-md-4 col-12 text-right">(0 = no maximum frequency)</label>
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <label class="col-md-4 col-3 text-right">Whitelist:</label>
                                            <div class="col-md-4 col-7">
                                                <input type="file" class="form-control"></div>
                                            <label class="col-md-1 col-2 text-right pt-0"><button type="button" class="btn btn-sm btn-danger">Clear</button></label>
                                         </div>
                                        <div class="row mb-1">
                                            <label class="col-md-4 col-3 text-right">Blacklist:</label>
                                            <div class="col-md-4 col-12 mb-1">
                                                <input type="file" class="form-control">
                                            </div>
                                            <label class="col-md-1 col-4 text-right pt-0"><button type="button" class="btn btn-sm btn-danger">Clear</button></label>
                                            <label class="col-md-1 col-4 text-right pt-0"><button type="button" class="btn btn-sm btn-info">Format</button></label>
                                            </div> 
                                         <div class="row mb-1">
                                             <div class="col-md-4 col-12"></div>
                                        <div class="col-md-8 col-12">
                                            <label class="radio-inline">
                                                <b>
                                                    <input type="checkbox" name="optradio" checked> Include non-words
                                                </b>
                                            </label>
                                        </div> 
                                        </div>  
                                        
                                    <div class="afsombg">
                                        <div class="row mb-1">
                                            <h2 class="col-md-12">Output options:</h2>
                                        </div>
                                        <div class="row mb-1">
                                            <label class="col-md-4 col-5">Frequency figures:</label>
                                            <div class="col-md-6 col-7">
                                                <label class="radio-inline">
                                                    <input type="radio" name="optradio" checked> Hit counts
                                                </label>
                                                <label class="radio-inline">
                                                    <input type="radio" name="optradio"> Document counts 
                                                </label>
                                                <label class="radio-inline">
                                                    <input type="radio" name="optradio"> ARF
                                                </label>
                                            </div>
                                        </div>
                                        <div class="row mb-1">
                                            <label class="col-md-4 col-5">Output type:</label>
                                            <div class="col-md-6 col-7">
                                                <label class="radio-inline">
                                                    <input type="radio" name="optradio"> Simple
                                                </label>
                                                <label class="radio-inline">
                                                    <input type="radio" name="optradio"> Keywords
                                                </label>
                                            </div>
                                        </div>
                                         <div class="row">
                                        <label class="col-md-4 mb-1">Reference (sub)corpus:</label>
                                        <div class="col-md-4 mb-1">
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
                                         <div class="col-md-3 mb-1">
                                           <select name="ref_usesubcorp" id="ref_usesubcorp">
    <option value="">(whole corpus)</option>
      <option value="">the rest of the corpus</option>  
        <option>Web_2013</option>
        <option>Web_2015</option>
        <option>Web_2016</option>
        <option>Web_2017</option>
        <option>Web_Domain_.et_Ethiopia</option>
        <option>Wikipedia_2017</option> 
  </select>
                                        </div>
                                    </div>
                                         <div class="row">
                                        <label class="col-md-4 mb-1">Change output attribute(s):</label>
                                        <div class="col-md-2 mb-1">
                                            <select name="corpname" class="form-control">
                                                <option value="am_wic">Select</option> 
                                                <option value="am_wic"></option> 
                                                <option value="am_wic"></option> 
                                            </select>
                                        </div>
                                              <div class="col-md-2 mb-1">
                                            <select name="corpname" class="form-control">
                                                <option value="am_wic">Select</option> 
                                                <option value="am_wic"></option> 
                                                <option value="am_wic"></option> 
                                            </select>
                                        </div>
                                              <div class="col-md-2 mb-1">
                                            <select name="corpname" class="form-control">
                                                <option value="am_wic">Select</option> 
                                                <option value="am_wic"></option> 
                                                <option value="am_wic"></option> 
                                            </select>
                                        </div> 
                                        </div> 
                                        <div class="row mb-1">
                                            <label class="col-md-4 col-6">Minimum frequency:</label>
                                            <div class="col-md-4 col-6">
                                                <input type="text" class="form-control">
                                            </div><label class="col-md-12 col-12 text-right">You can select one or more output attributes. Please note that this option can be time-consuming.</label> 
                                        </div>  
                                        <div class="row mb-1 mt-2">
                                            <div class="col-md-6 col-7"> <button type="button" class="btn btn-info btn-sm">Make Word List</button> </div>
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