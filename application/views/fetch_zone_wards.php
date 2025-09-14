<option value="">Select Ward</option>
        <?php
        if(!empty($wards)){
            foreach($wards as $ward){
        ?>
        <option value="<?php echo $ward->Name;?>"><?php echo $ward->Name;?></option>
        <?php
        }}
        ?>