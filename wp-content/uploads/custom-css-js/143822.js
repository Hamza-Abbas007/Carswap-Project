<!-- start Simple Custom CSS and JS -->
<script type="text/javascript">
 

document.getElementById('car_type').addEventListener('change', function() {
        var carType = this.value;
        var cylinderInput = document.getElementById('cylinder_capacity');
        var label = document.querySelector('.stm-label');

        if (carType === 'electric') {
            cylinderInput.removeAttribute('required');
            label.querySelector('sup').style.display = 'none'; // Remove asterisk
        } else {
            cylinderInput.setAttribute('required', 'required');
            label.querySelector('sup').style.display = 'inline'; // Show asterisk
        }
    });</script>
<!-- end Simple Custom CSS and JS -->
