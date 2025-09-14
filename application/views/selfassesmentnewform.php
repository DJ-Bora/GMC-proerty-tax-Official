<!DOCTYPE html>
<html lang="en-us">
    <head>
        <meta charset="UTF-8">
        <title>Responsive Registaration Form</title>
        <link rel="stylesheet" type="text/css" href="" >

        <!--
        <script src="https://ajax.aspnetcdn.com/ajax/jQuery/jquery-3.2.1.min.js"></script>   href="<?=base_url('asset/css/stylesheet.css');?>" >
  
        <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/js/bootstrap-datepicker.js"></script>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/css/bootstrap-datepicker.css" rel="stylesheet"/>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
        <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet"/>

-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/js/bootstrap-datepicker.js"></script>
        <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/css/bootstrap-datepicker.css" rel="stylesheet"/>
<style>
    *{box-sizing: border-box;
}
 
input[type=text],input[type=number],select,input[type=select]
{
    width: 95%;
    padding: 12px;
    border: 1px solid rgb(168, 166, 166);
    border-radius: 4px;
    resize: vertical;
}

input[type=radio],input[type=checkbox]{
    width: 5%;
    padding-left: 0%;
    border: 1px solid rgb(168, 166, 166);
    border-radius: 4px;
    resize: vertical;
}

label{
    padding: 12px 12px 12px 0;
    display: inline-block;
    color: white;
    font-family: sans-serif !important;
}
.row {
  padding: 0px 22px;
}
.container{
    border-radius: 5px;
    background-color:#f2f2f2;
    padding: 20px;
    width: 55% !important;
    margin: auto;
    background: rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(5px);
  border-radius: 10px;
  box-shadow: 0 25px 45px rgba(0, 0, 0, 0.2);
}
input[type=radio] {
  margin-left: 0px !important;
}
span {
  margin: 0px 23px 0px 18px;
}
.col-10{
    float: left;
    width:40%;
    margin-top: 6px;
}
.col-90{
    float: left;
    width: 60%;
    margin-top: 6px;
}
.radio,.file{
    margin-top: 17px !important;
    color: white;
    font-family: sans-serif !important;
}
.row:after{
    content: "";
    display: table;
    clear: both;
}
h4 {
    margin: 20px 0px 10px !important;
    font-size: 16px !important;
    padding: 0px 8px;
}
li{
  list-style-type: none;
  color: white
}
.floortablediv #measurement,#parkingmeasure {
  width: 50%;
  position: relative;
    top: -11px;
  background: none;
  border-top: none;
  border-left: none;
  border-right: none;
  padding: 4px;
  border-bottom: 1px solid white;
  border-radius: inherit;
  color: white;
  text-align: center;
}
.floortablediv table {
  width: 100%;
  font-family: sans-serif !important;
}
.floortablediv th, td{
  padding: 10px 20px !important;
  /* color: white; */
}
.floortablediv{
color: white;
}
@import url('https://fonts.googleapis.com/css2?family=El+Messiri:wght@700&display=swap');

* {
  margin: 0;
  padding: 0;
 
}

body {
  background: #031323;
  overflow-x: hidden;
  font-family: auto !important;
}

.radio label {
  padding-left: 0px !important;
  padding: 0px;
  margin-right: 21px;
}
.container {
    background: #35353b;
    opacity: 0.8;
    width: 80% !important;
}

input.btn.btn-success.mt-5 {
    background: #e91e63;
    /* margin-right:10px;
    margin-top:20px; */
}
.form {
  position: relative;
  width: 100%;
  height: 100%;
}

</style>

    </head>
       
    <body>


              
        <div class="container">

        <?php echo form_open_multipart('Selfassesment/calculate');?>

            <div class="row">
                <div class="col-10">
                    <label for="" required >Land Type:</label>
                </div>
                <div class="col-90">
                    <select>
                        <option  style="display:none;"></option>
                        <option value="">Select</option>
                        <option value="">Patta land</option>
                        <option value="">Govt land</option>
                        <option value="">Actionpatta land</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-10">
                    <label for="" required >Building Type:</label>
                </div>
                <div class="col-90">
                    <select>
                        <option  style="display:none;"></option>
                        <option value="">Select</option>
                        <option>Type</option>
                        <option>SCC</option>
                        <option>Pucca</option>
                        <option>semi-pucca</option>
                        <option>kuchha</option>
                        
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-10">
                    <label for="qualification" required >Building Usage:</label>
                </div>
                <div class="col-90">
                    <select>
                        <option  style="display:none;"></option>
                        <option value="">Select</option>
                        <option>Commercial2</option>
                        <option>Commercial3</option>
                        <option>Commercial4</option>
                        <option>vacand land</option>
                        <option>Towers</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-10">
                    <label for="" required >Zone :</label>
                </div>
                <div class="col-90">
                    <select>
                        <option  style="display:none;"></option>
                        <option value="">Select</option>
                        <option>East</option>
                        <option>West</option>
                        <option>South</option>
                        <option>central</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-10">
                    <label required >Ward No :</label>
                </div>
                <div class="col-90">
                    <select>
                        <option  style="display:none;"></option>
                        <option value="">Select</option>
                        <option value="BCA">A</option>
                        <option value="BCA">B</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-10">
                    <label required >Road No :</label>
                </div>
                <div class="col-90">
                    <select>
                        <option  style="display:none;"></option>
                        <option value="">Select</option>
                        <option value="BCA">BCA</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-10">
                    <label for="">How many floors your building have?:</label>
                </div>
                <div class="col-90">
                    <input type="number" id="floors">
                </div>
            </div>
            <div class="row">
                <div class="col-10">
                   
                </div>
                
                    <div class="col-90 floortablediv">
                        <ul id="floors2"></ul>
                    </div>
                
            </div>
            <div class="row">
                <div class="col-10">
                    <label for="" required>Any vacant Land :</label>
                </div>
                <div class="col-90 radio">
                    <input type="radio" name="vacantland" id="vacantland1" onclick="show3()"/> <label for="vacantland1">Yes</label>
                    <input type="radio"  name="vacantland" id="vacantland2" onclick="show4()"/> <label for="vacantland2">No</label>
                </div>
            </div>
            <div class="row">
                <div class="col-10">
                    
                </div>
                <div class="col-90 inputdiv" id="vacantlandyes" style="display: none">
                    <div class="row">
                        <div class="col-3" style="width: 40%;float: left; color:white">enter the measurement</div>
                        <div class="col-9" style="width: 60%;float: left;"><input type="text" id="parkingmeasure" name="vacantland" /></div>
                    </div>
                    
                </div>
            </div>
            <h4 style="color:#e91e63;">Residential</h4>
            <div class="row">
                <div class="col-10">
                    <label for="">Enter Residential measurement:</label>
                </div>
                <div class="col-90">
                    <input type="text"  name="residential">
                </div>
            </div>
            <h4 style="color:#e91e63;">Residential Rented</h4>
            <div class="row">
                <div class="col-10">
                    <label for="">Enter Residential measurement:</label>
                </div>
                <div class="col-90">
                    <input type="text">
                </div>
            </div>
            <h4 style="color:#e91e63;">Commercial </h4>
            <div class="row">
                <div class="col-10">
                    <label for="">Enter Commercial measurement:</label>
                </div>
                <div class="col-90">
                    <input type="text"  name="commercial">
                </div>
            </div>
            <div class="row">
                <div class="col-10">
                    <label for="">Upload Property docs:</label>
                </div>
                <div class="col-90 file">
                    <input type="file">
                </div>
            </div>
            <div class="row">
                <div class="col-10">
                    <label for="" required>Id there a mezzanine floor:</label>
                </div>
                <div class="col-90">
                    <input type="radio" name="mezzanine" id="mezzanine1" onclick="show1()"/> <label for="">Yes</label>
                    <input type="radio"  name="mezzanine" id="mezzanine2" onclick="show2()"/> <label for="">No</label>
                </div>
            </div>
            <div class="row">
                <div class="col-10">
                    
                </div>
                <div class="col-90 inputdiv" id="mezzanineyes" style="display: none">
                    <div class="row">
                        <div class="col-3" style="width: 40%;float: left; color:white">enter the measurement</div>
                        <div class="col-9" style="width: 60%;float: left;"><input type="text" id="parkingmeasure" /></div>
                    </div>
                    
                </div>
            </div>
            
            <div class="row">
                <div class="col-10">
                    <label for="" required>Is there parking in the building?:</label>
                </div>
                <div class="col-90 radio">
                    <input type="radio" name="parking" id="parking1" onclick="ShowHideDiv()"/> <label>Yes</label>
                    <input type="radio"  name="parking" id="parking2" onclick="ShowHideDiv()"/> <label>No</label>
                </div>
            </div>
            <div class="row">
                <div class="col-10">
                    
                </div>
                <div class="col-90 inputdiv" id="parkingyes" style="display: none">
                    <div class="row">
                        <div class="col-3" style="width: 40%;float: left; color:white">enter the measurement</div>
                        <div class="col-9" style="width: 60%;float: left;"><input type="text" id="parkingmeasure" /></div>
                        <div class="col-10">
                            <label for="" required>Tiles?:</label>
                        </div>
                        <div class="col-90 radio">
                            <input type="radio" name="tiles" id="tiles1" /> <label>Yes</label>
                            <input type="radio"  name="tiles" id="tiles2"/> <label>No</label>
                        </div>
                    </div>
                    
                </div>
            </div>
            <div class="row">
                <div class="col-10">
                    <label for="" required>Year of Construction:</label>
                </div>
                <div class="col-90">
                    <input type="text" id="datepicker" />
                </div>
            </div>


            <div class="row pt-4">
                  
                  <div class="col-lg-12 m-auto">
                      <input type="submit" name="submit" class="btn btn-primary" value="Submit Details">
                  </div>

            </div>
            
</form>
           
        </div>
    
       
<script>
    $("#datepicker").datepicker({
        format: "yyyy",
        viewMode: "years", 
        minViewMode: "years"
    });
        
</script>

    <script type='text/javascript'>

    document.getElementById("floors").addEventListener("keyup", function()
    {
     // alert(this.value);
  
    var numberOfBoxes=parseInt(this.value);

    var boxesHTML="";

    console.log(numberOfBoxes);

   
      for (var i=0; numberOfBoxes >i; i++)
      {
         var boxesString="<div class='form-group  floordiv'> floor -"+i+" <br><label>Measurement (sq m):</label><input type='number'  name='Amount[]' id='parkingmeasure' class='col-sm-3 mt-1' /> <label> if tiles<input type='checkbox'  name='checktiles[]' style='width:40%' class='col-sm-9 mt-1' /> </label> </div>";
      
         boxesHTML+=boxesString;
        
      }
    document.getElementById('floors2').innerHTML=boxesHTML;

      });

      </script>



<script type="text/javascript">
  
    function show1(){
        document.getElementById('mezzanineyes').style.display ='block';
      }
      function show2(){
        document.getElementById('mezzanineyes').style.display = 'none';
      }
</script>
<script type="text/javascript">
    function ShowHideDiv() {
        var chkYes = document.getElementById("parking1");
        var dvPassport = document.getElementById("parkingyes").style.display = chkYes.checked ? "block" : "none";
        
    }
   
</script>

<script type="text/javascript">
    function show3(){
        document.getElementById('vacantlandyes').style.display ='block';
      }
      function show4(){
        document.getElementById('vacantlandyes').style.display = 'none';
      }
</script>

    </body>
</html>