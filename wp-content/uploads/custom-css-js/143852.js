<!-- start Simple Custom CSS and JS -->
<script type="text/javascript">
 

document.addEventListener('DOMContentLoaded', function () {
    // Add custom styles for the tooltip
    var style = document.createElement('style');
    style.innerHTML = `
        .custom-tooltip {
            position: absolute;
            background-color: #003e21;
            color: #fff;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            visibility: hidden;
            opacity: 0;
            transition: opacity 0.3s;
            z-index: 1000;
        }
    `;
    document.head.appendChild(style);

    // Select the element(s) you want to add tooltips to
    var elements = document.querySelectorAll('.stm-layout-header-listing #wrapper .header-listing .listing-right-actions .lOffer-compare');

    // Loop through each element
    elements.forEach(function (element) {
        // Check if the element has a data-tooltip attribute
        var tooltipContent = element.getAttribute('data-tooltip');
        
        // If there's no data-tooltip attribute, use a default message
        if (!tooltipContent) {
            tooltipContent = 'Click to compare your car';
        }

        // Create the tooltip element
        var tooltip = document.createElement('div');
        tooltip.classList.add('custom-tooltip');
        tooltip.textContent = tooltipContent;
        document.body.appendChild(tooltip);

        // Show the tooltip when hovering over the element
        element.addEventListener('mouseenter', function () {
            tooltip.style.visibility = 'visible';
            tooltip.style.opacity = '1';

            // Get the position of the element
            var rect = element.getBoundingClientRect();
            tooltip.style.left = rect.left + rect.width / 2 - tooltip.offsetWidth / 2 + 'px';
            tooltip.style.top = rect.top - tooltip.offsetHeight - 5 + 'px';
        });

        // Hide the tooltip when mouse leaves the element
        element.addEventListener('mouseleave', function () {
            tooltip.style.visibility = 'hidden';
            tooltip.style.opacity = '0';
        });
    });
});

document.addEventListener('DOMContentLoaded', function () {
    // Add custom styles for the tooltip
    var style = document.createElement('style');
    style.innerHTML = `
        .custom-tooltip {
            position: absolute;
            background-color: #003e21;
            color: #fff;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            visibility: hidden;
            opacity: 0;
            transition: opacity 0.3s;
            z-index: 1000;
        }
    `;
    document.head.appendChild(style);

    // Select the element(s) you want to add tooltips to
    var elements = document.querySelectorAll('.stm-layout-header-listing #wrapper .header-listing .listing_add_cart > div > i');

    // Loop through each element
    elements.forEach(function (element) {
        // Check if the element has a data-tooltip attribute
        var tooltipContent = element.getAttribute('data-tooltip');
        
        // If there's no data-tooltip attribute, use a default message
        if (!tooltipContent) {
            tooltipContent = 'Click to add your car';
        }

        // Create the tooltip element
        var tooltip = document.createElement('div');
        tooltip.classList.add('custom-tooltip');
        tooltip.textContent = tooltipContent;
        document.body.appendChild(tooltip);

        // Show the tooltip when hovering over the element
        element.addEventListener('mouseenter', function () {
            tooltip.style.visibility = 'visible';
            tooltip.style.opacity = '1';

            // Get the position of the element
            var rect = element.getBoundingClientRect();
            tooltip.style.left = rect.left + rect.width / 2 - tooltip.offsetWidth / 2 + 'px';
            tooltip.style.top = rect.top - tooltip.offsetHeight - 5 + 'px';
        });

        // Hide the tooltip when mouse leaves the element
        element.addEventListener('mouseleave', function () {
            tooltip.style.visibility = 'hidden';
            tooltip.style.opacity = '0';
        });
    });
});

document.addEventListener('DOMContentLoaded', function () {
    // Add custom styles for the tooltip
    var style = document.createElement('style');
    style.innerHTML = `
        .custom-tooltip {
            position: absolute;
            background-color: #003e21;
            color: #fff;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            visibility: hidden;
            opacity: 0;
            transition: opacity 0.3s;
            z-index: 1000;
        }
    `;
    document.head.appendChild(style);

    // Select the element(s) you want to add tooltips to
    var elements = document.querySelectorAll('.elementor-92475 .elementor-element.elementor-element-11dd5c4 .filter-listing .tab-content');

    // Loop through each element
    elements.forEach(function (element) {
        // Check if the element has a data-tooltip attribute
        var tooltipContent = element.getAttribute('data-tooltip');
        
        // If there's no data-tooltip attribute, use a default message
        if (!tooltipContent) {
            tooltipContent = 'Apply filters to search a car';
        }

        // Create the tooltip element
        var tooltip = document.createElement('div');
        tooltip.classList.add('custom-tooltip');
        tooltip.textContent = tooltipContent;
        document.body.appendChild(tooltip);

        // Show the tooltip when hovering over the element
        element.addEventListener('mouseenter', function () {
            tooltip.style.visibility = 'visible';
            tooltip.style.opacity = '1';

            // Get the position of the element
            var rect = element.getBoundingClientRect();
            tooltip.style.left = rect.left + rect.width / 2 - tooltip.offsetWidth / 2 + 'px';
            tooltip.style.top = rect.top - tooltip.offsetHeight - 5 + 'px';
        });

        // Hide the tooltip when mouse leaves the element
        element.addEventListener('mouseleave', function () {
            tooltip.style.visibility = 'hidden';
            tooltip.style.opacity = '0';
        });
    });
});

document.addEventListener('DOMContentLoaded', function () {
    // Add custom styles for the tooltip
    var style = document.createElement('style');
    style.innerHTML = `
        .custom-tooltip {
            position: absolute;
            background-color: #003e21;
            color: #fff;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            visibility: hidden;
            opacity: 0;
            transition: opacity 0.3s;
            z-index: 1000;
        }
    `;
    document.head.appendChild(style);

    // Select the element(s) you want to add tooltips to
    var elements = document.querySelectorAll('.stm-layout-header-listing #wrapper .header-listing .listing-right-actions .lOffer-account-unit');

    // Loop through each element
    elements.forEach(function (element) {
        // Check if the element has a data-tooltip attribute
        var tooltipContent = element.getAttribute('data-tooltip');
        
        // If there's no data-tooltip attribute, use a default message
        if (!tooltipContent) {
            tooltipContent = 'Click to register/view profile';
        }

        // Create the tooltip element
        var tooltip = document.createElement('div');
        tooltip.classList.add('custom-tooltip');
        tooltip.textContent = tooltipContent;
        document.body.appendChild(tooltip);

        // Show the tooltip when hovering over the element
        element.addEventListener('mouseenter', function () {
            tooltip.style.visibility = 'visible';
            tooltip.style.opacity = '1';

            // Get the position of the element
            var rect = element.getBoundingClientRect();
            tooltip.style.left = rect.left + rect.width / 2 - tooltip.offsetWidth / 2 + 'px';
            tooltip.style.top = rect.top - tooltip.offsetHeight - 5 + 'px';
        });

        // Hide the tooltip when mouse leaves the element
        element.addEventListener('mouseleave', function () {
            tooltip.style.visibility = 'hidden';
            tooltip.style.opacity = '0';
        });
    });
});





</script>
<!-- end Simple Custom CSS and JS -->
