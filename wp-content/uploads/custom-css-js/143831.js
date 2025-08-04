<!-- start Simple Custom CSS and JS -->
<script type="text/javascript">
 document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll(".stm-seller-title.stm-main-title").forEach(title => {
            // Create the tooltip icon
            let tooltip = document.createElement("span");
            tooltip.classList.add("seller-tooltip-icon");
            tooltip.innerHTML = "?";

            // Create the tooltip text element
            let tooltipText = document.createElement("span");
            tooltipText.classList.add("seller-tooltip-text");
            tooltipText.innerHTML = `Készítse el, majd töltse fel autói hirdetését a Garázsába, hirdetési kötelezettség nélkül. Egy gombnyomásra válthat aktív vagy passzív hirdetési státusz között, esetleg felajánlhatja cserére más hirdetőknek autóit.`;

            // Append tooltip text inside the tooltip icon
            tooltip.appendChild(tooltipText);
            title.appendChild(tooltip);

            // Adjust tooltip position dynamically
            tooltip.addEventListener("mouseenter", function () {
                let rect = tooltipText.getBoundingClientRect();
                let containerRect = title.getBoundingClientRect();

                // Ensure tooltip stays within container bounds
                if (rect.right > containerRect.right) {
                    tooltipText.style.left = "auto";
                    tooltipText.style.right = "0";
                    tooltipText.style.transform = "translateX(0)";
                } else {
                    tooltipText.style.left = "50%";
                    tooltipText.style.right = "auto";
                    tooltipText.style.transform = "translateX(-50%)";
                }

                // If tooltip is too high, move it down
                if (rect.top < 0) {
                    tooltipText.style.bottom = "auto";
                    tooltipText.style.top = "120%";
                } else {
                    tooltipText.style.bottom = "120%";
                    tooltipText.style.top = "auto";
                }
            });
        });

        // Inject CSS styles dynamically
        let style = document.createElement("style");
        style.innerHTML = `
            .seller-tooltip-icon {
                display: inline-block;
                margin-left: 5px;
                width: 20px;
                height: 20px;
                line-height: 20px;
                text-align: center;
                border-radius: 50%;
                background-color: black;
                color: white;
                font-weight: 600;
                cursor: pointer;
                font-size: 14px;
                position: relative;
                top: -3px;
                z-index: 9999;
            }

            .seller-tooltip-text {
                visibility: hidden;
                position: absolute;
                left: 50%;
                bottom: 120%;
                transform: translateX(-50%);
                background: black;
                color: white;
                padding: 10px 12px; 
                border-radius: 5px;
                font-size: 13px;
                font-weight: 400;
                text-align: left;
                z-index: 10000;
                max-width: 280px;
                width: max-content;
                min-width: 140px;
                white-space: normal;
                word-wrap: break-word;
                overflow-wrap: break-word;
                box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
                opacity: 0;
                transition: opacity 0.3s ease;

                
                letter-spacing: 0.5px;
                word-spacing: 1px;
                line-height: 1.6;
            }

            .seller-tooltip-icon:hover .seller-tooltip-text {
                visibility: visible;
                opacity: 1;
            }

            
            @media (max-width: 768px) {
                .seller-tooltip-text {
                    max-width: 85%;
                    width: auto;
                    white-space: normal;
                    text-align: left;
                    left: 0;
                    transform: none;
                    font-size: 12px;
                    padding: 8px 10px;
                }
            }
        `;
        document.head.appendChild(style);
    });



//listings

    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll(".w-full").forEach(container => {
            let btn = container.querySelector(".btn");
            if (!btn) return; // Skip if no button is found

            // Ensure parent allows tooltip visibility
            container.style.position = "relative";
            container.style.overflow = "visible";
            btn.style.position = "relative";
            btn.style.overflow = "visible";

            // Create the tooltip wrapper
            let tooltipWrapper = document.createElement("div");
            tooltipWrapper.classList.add("listing-tooltip-wrapper");

            // Create the tooltip icon
            let tooltip = document.createElement("span");
            tooltip.classList.add("listing-tooltip-icon");
            tooltip.innerHTML = "?";

            // Create the tooltip text element
            let tooltipText = document.createElement("span");
            tooltipText.classList.add("listing-tooltip-text");
            tooltipText.innerHTML = `Töltse ki autója adatait vagy válassza ki egy autóját Garázsából és küldje <br> 
            a hirdetőnek, majd várjon a másik fél válaszára. Amennyiben őt is érdekli a <br> 
            cserelehetőség vegyék fel a kapcsolatot.`;

            // Append tooltip text inside the tooltip icon
            tooltip.appendChild(tooltipText);
            tooltipWrapper.appendChild(tooltip);

            // Append tooltip outside the button
            container.appendChild(tooltipWrapper);

            // Adjust tooltip position dynamically on hover
            tooltip.addEventListener("mouseenter", function () {
                let rect = tooltipText.getBoundingClientRect();
                let containerRect = btn.getBoundingClientRect();

                // Ensure tooltip stays inside container
                if (rect.right > containerRect.right) {
                    tooltipText.style.left = "auto";
                    tooltipText.style.right = "0";
                    tooltipText.style.transform = "translateX(0)";
                } else {
                    tooltipText.style.left = "50%";
                    tooltipText.style.right = "auto";
                    tooltipText.style.transform = "translateX(-50%)";
                }

                // Prevent tooltip from going above viewport
                if (rect.top < 0) {
                    tooltipText.style.bottom = "auto";
                    tooltipText.style.top = "120%";
                } else {
                    tooltipText.style.bottom = "120%";
                    tooltipText.style.top = "auto";
                }
            });
        });

        // Inject Scoped CSS Styles Dynamically
        let style = document.createElement("style");
        style.innerHTML = `
            .listing-tooltip-wrapper {
                position: absolute;
                top: 0;
                right: 0;
                z-index: 1000;
            }

            .listing-tooltip-icon {
                display: inline-block;
                width: 20px;
                height: 20px;
                line-height: 20px;
                text-align: center;
                border-radius: 50%;
                background-color: black;
                color: white;
                cursor: pointer;
                font-size: 14px;
                position: absolute;
                top: 5px;
                right: 5px;
                z-index: 1000;
                font-weight: bold;
            }

            .listing-tooltip-text {
                visibility: hidden;
                position: absolute;
                right: 0;
                bottom: 120%;
                background: black;
                color: white;
                padding: 10px 12px; 
                border-radius: 5px;
                font-size: 14px;
                font-weight: 400;
                text-align: left;
                z-index: 9999;
                max-width: 280px;
                width: max-content;
                min-width: 140px;
                white-space: normal;
                word-wrap: break-word;
                word-break: break-word;
                overflow-wrap: break-word;
                box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
                opacity: 0;
                transition: opacity 0.3s ease;

                
                letter-spacing: 0.5px; 
                word-spacing: 1px; 
                line-height: 1.6; 
            }

            .listing-tooltip-icon:hover .listing-tooltip-text {
                visibility: visible;
                opacity: 1;
            }

            
            @media (max-width: 768px) {
                .listing-tooltip-text {
                    max-width: 85%;
                    width: auto;
                    white-space: normal;
                    text-align: left;
                    left: auto;
                    right: 0;
                    transform: none;
                    font-size: 13px; 
                    padding: 8px 10px; 
                }
            }
        `;
        document.head.appendChild(style);
    });


//kinalatunk the 3rd
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".stm-schedule").forEach(scheduleBtn => {
        // Create a wrapper div to hold both elements
        let wrapper = document.createElement("div");
        wrapper.classList.add("kinalat-tooltip-wrapper");

        // Create the tooltip icon
        let tooltip = document.createElement("span");
        tooltip.classList.add("kinalat-tooltip-icon");
        tooltip.innerHTML = "?";

        // Create the tooltip text element
        let tooltipText = document.createElement("span");
        tooltipText.classList.add("kinalat-tooltip-text");
        tooltipText.innerHTML = `Válasszon az ön számára egy megfelelő időpontot és jelezze a hirdetőnek megtekintési szándékát. Ezután várjon a válaszra.`;

        // Append tooltip text inside the tooltip icon
        tooltip.appendChild(tooltipText);

        // Wrap the original element
        scheduleBtn.parentNode.insertBefore(wrapper, scheduleBtn);
        wrapper.appendChild(scheduleBtn);
        wrapper.appendChild(tooltip); // Move tooltip to the right

        // Adjust tooltip position dynamically
        tooltip.addEventListener("mouseenter", function () {
            let rect = tooltipText.getBoundingClientRect();
            let containerRect = wrapper.getBoundingClientRect();

            // Ensure tooltip stays inside container
            if (rect.right > window.innerWidth) {
                tooltipText.style.left = "auto";
                tooltipText.style.right = "0";
                tooltipText.style.transform = "translateX(0)";
            } else {
                tooltipText.style.left = "50%";
                tooltipText.style.right = "auto";
                tooltipText.style.transform = "translateX(-50%)";
            }

            // Prevent tooltip from going above viewport
            if (rect.top < 0) {
                tooltipText.style.bottom = "auto";
                tooltipText.style.top = "120%";
            } else {
                tooltipText.style.bottom = "120%";
                tooltipText.style.top = "auto";
            }
        });
    });

    // Inject Scoped CSS Styles Dynamically
    let style = document.createElement("style");
    style.innerHTML = `
        .kinalat-tooltip-wrapper {
            display: flex;
            align-items: center;
            gap: 8px;
            position: relative;
        }

        .kinalat-tooltip-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 18px;
            height: 18px;
            line-height: 18px;
            border-radius: 50%;
            background-color: black;
            color: white;
            font-weight: 400;
            cursor: pointer;
            font-size: 12px;
            z-index: 1000;
            position: relative;
            top: -2px;
        }

        .kinalat-tooltip-text {
    visibility: hidden;
    position: absolute;
    left: 50%;
    bottom: 120%;
    background: black;
    color: white;
    padding: 10px 12px; 
    border-radius: 5px;
    font-size: 14px;
    font-weight: 400;
    text-align: left;
    z-index: 9999;
    max-width: 280px;
    width: max-content;
    min-width: 140px;
    white-space: normal;
    word-wrap: break-word;
    word-break: break-word;
    overflow-wrap: break-word;
    box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
    transform: translateX(-50%);
    opacity: 0;
    transition: opacity 0.3s ease;

    
    letter-spacing: 0.5px; 
    word-spacing: 1px; 
    line-height: 1.6; 
}



        .kinalat-tooltip-icon:hover .kinalat-tooltip-text {
            visibility: visible;
            opacity: 1;
        }

		
@media (max-width: 768px) {
    .kinalat-tooltip-text {
        max-width: 85%;
        width: auto;
        left: auto;
        right: 0;
        transform: none;
        text-align: left;
        font-size: 13px; 
        padding: 8px 10px; 
    }
}
    `;
    document.head.appendChild(style);
});


//eladasi mod

document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll(".stm-label.heading-font").forEach(label => {
            if (label.textContent.trim().startsWith("Eladási mód")) {
                // Create tooltip icon
                let tooltip = document.createElement("span");
                tooltip.classList.add("eladasi-tooltip-icon");
                tooltip.innerHTML = "?";

                // Create tooltip text
                let tooltipText = document.createElement("span");
                tooltipText.classList.add("eladasi-tooltip-text");
                tooltipText.innerHTML = `
                    <strong>Eladó:</strong> Kizárólag eladni szeretné autóját, nem érdekli csere <br> <br>
                    <strong>Eladó/Csere:</strong> Eladná, akár el is cserélné autóját <br> <br>
                    <strong>Csere:</strong> Kizárólag cserélni szeretné autóját, nem eladó
                `;

                // Append tooltip text inside tooltip icon
                tooltip.appendChild(tooltipText);

                // Append tooltip next to the label
                label.appendChild(tooltip);
            }
        });

        // Inject Scoped CSS Styles Dynamically
        let style = document.createElement("style");
        style.innerHTML = `

 .stm_add_car_form
        .stm_upload_car_form{
			overflow: visible !important;
}
            .eladasi-tooltip-icon {
                display: inline-block;
                margin-left: 6px;
                width: 20px;
                height: 20px;
                line-height: 20px;
                text-align: center;
                border-radius: 50%;
                background-color: black;
                color: white;
                font-weight: 600;
                cursor: pointer;
                font-size: 13px;
                position: relative;
                top: -2px;
                z-index: 1000;
            }

            .eladasi-tooltip-text {
                visibility: hidden;
                position: absolute;
                left: 50%;
                bottom: 120%;
                background: black;
                color: white;
                padding: 10px 12px;
                border-radius: 6px;
                font-size: 13px;
                font-weight: 400;
                text-align: left;
                z-index: 10000;
                max-width: 300px;
                width: max-content;
                min-width: 140px;
                white-space: normal;
                word-wrap: break-word;
                overflow-wrap: break-word;
                box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
                transform: translateX(-50%);
                opacity: 0;
                transition: opacity 0.3s ease;

                
                letter-spacing: 0.5px;
                word-spacing: 1px;
                line-height: 1.5;
            }

            .eladasi-tooltip-icon:hover .eladasi-tooltip-text {
                visibility: visible;
                opacity: 1;
            }

            @media (max-width: 768px) {
                .eladasi-tooltip-text {
                    max-width: 85%;
                    width: auto;
                    white-space: normal;
                    left: auto;
                    right: 0;
                    transform: none;
                    font-size: 12px;
                    padding: 8px 10px;
                }
            }
        `;
        document.head.appendChild(style);
    });


//eladasi in home page
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".stm-select-col.elementor-repeater-item-a066d5b").forEach(selectContainer => {
        // Create tooltip icon
        let tooltip = document.createElement("span");
        tooltip.classList.add("eladas-tooltip-icon");
        tooltip.innerHTML = "?";

        // Create tooltip text
        let tooltipText = document.createElement("span");
        tooltipText.classList.add("eladas-tooltip-text");
        tooltipText.innerHTML = `
            <strong>Eladó:</strong> Kizárólag eladni szeretné autóját, nem érdekli csere <br> <br>
            <strong>Eladó/Csere:</strong> Eladná, akár el is cserélné autóját <br> <br>
            <strong>Csere:</strong> Kizárólag cserélni szeretné autóját, nem eladó
        `;

        // Append tooltip text inside tooltip icon
        tooltip.appendChild(tooltipText);

        // Ensure the container is positioned correctly
        selectContainer.style.position = "relative";

        // Style tooltip position to the right of the container
        tooltip.style.position = "absolute";
        tooltip.style.right = "15px"; // Adjust for spacing
        tooltip.style.top = "80%";
        tooltip.style.transform = "translateY(-50%)";

        // Append tooltip to the container
        selectContainer.appendChild(tooltip);
    });

    // Inject Scoped CSS Styles Dynamically
    let style = document.createElement("style");
    style.innerHTML = `
			
		.stm_dynamic_listing_filter .tab-content .stm-filter-tab-selects{
overflow: visible !important;
}
        .eladas-tooltip-icon {
            display: inline-block;
            width: 16px;
            height: 16px;
            line-height: 20px;
            text-align: center;
            border-radius: 50%;
            background-color: black;
            color: white;
            font-weight: 600;
            cursor: pointer;
            font-size: 13px;
            z-index: 10000;
        }

        .eladas-tooltip-text {
            visibility: hidden;
            position: absolute;
            left: 50%;
            bottom: 120%;
            background: rgba(0, 0, 0, 0.9);
            color: white;
            padding: 10px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 400;
            text-align: left;
            z-index: 99999 !important;
            max-width: 300px;
            width: max-content;
            min-width: 140px;
            white-space: normal;
            word-wrap: break-word;
            overflow-wrap: break-word;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
            transform: translateX(-50%);
            opacity: 0;
            transition: opacity 0.3s ease-in-out, transform 0.2s ease-in-out;
            letter-spacing: 0.5px;
            word-spacing: 1px;
            line-height: 1.5;
        }

        .eladas-tooltip-icon:hover .eladas-tooltip-text {
            visibility: visible;
            opacity: 1;
            transform: translateX(-50%) translateY(-5px);
        }

        @media (max-width: 768px) {
            .eladas-tooltip-text {
                max-width: 85%;
                width: auto;
                white-space: normal;
                left: auto;
                right: 0;
                transform: none;
                font-size: 12px;
                padding: 8px 10px;
            }
        }
    `;
    document.head.appendChild(style);
});



//amire in hirdetes
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".stm-car-listing-data-single.stm-border-top-unit .title.heading-font").forEach(title => {
        if (title.textContent.trim() === "Amire cserélném") {
            // Create tooltip icon
            let tooltip = document.createElement("span");
            tooltip.classList.add("amire-tooltip-icon");
            tooltip.innerHTML = "?";

            // Create tooltip text
            let tooltipText = document.createElement("span");
            tooltipText.classList.add("amire-tooltip-text");
            tooltipText.innerHTML = `
                A hirdető az alábbi paraméterekkel rendelkező járműre cserélné jelenlegi autóját.
                Az öné pont megfelel? Vegye fel vele a kapcsolatot!
            `;

            // Append tooltip text inside tooltip icon
            tooltip.appendChild(tooltipText);

            // Append tooltip next to the title
            title.appendChild(tooltip);
        }
    });

    // Inject Scoped CSS Styles Dynamically
    let style = document.createElement("style");
    style.innerHTML = `
        .amire-tooltip-icon {
            display: inline-block;
            margin-left: 8px;
            width: 20px;
            height: 20px;
            line-height: 20px;
            text-align: center;
            border-radius: 50%;
            background-color: black;
            color: white;
            font-weight: bold;
            cursor: pointer;
            font-size: 13px;
            position: relative;
            top: -2px;
            z-index: 10000;
        }

        .amire-tooltip-text {
            visibility: hidden;
            position: absolute;
            left: 50%;
            bottom: 130%;
            background: rgba(0, 0, 0, 0.9);
            color: white;
            padding: 12px 14px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 400;
            text-align: left;
            z-index: 99999;
            max-width: 320px;
            width: max-content;
            min-width: 140px;
            white-space: normal;
            word-wrap: break-word;
            overflow-wrap: break-word;
            box-shadow: 2px 4px 12px rgba(0, 0, 0, 0.25);
            transform: translateX(-50%);
            opacity: 0;
            transition: opacity 0.3s ease-in-out, transform 0.2s ease-in-out;
            letter-spacing: 0.4px;
            word-spacing: 1px;
            line-height: 1.6;
        }

        .amire-tooltip-icon:hover .amire-tooltip-text {
            visibility: visible;
            opacity: 1;
            transform: translateX(-50%) translateY(-5px);
        }

        @media (max-width: 768px) {
            .amire-tooltip-text {
                max-width: 85%;
                width: auto;
                left: auto;
                right: 0;
                transform: none;
                font-size: 12px;
                padding: 10px 12px;
            }
        }
    `;
    document.head.appendChild(style);
});



//status
document.addEventListener("DOMContentLoaded", function () {
    function addTooltipToStatus() {
        document.querySelectorAll(".col-md-12.col-sm-12.stm-filter_listing_status").forEach(container => {
            if (container.querySelector(".status-tooltip-icon")) return; // Avoid duplicates

            // Create tooltip icon
            let tooltip = document.createElement("span");
            tooltip.classList.add("status-tooltip-icon");
            tooltip.innerHTML = "?";

            // Create tooltip text element
            let tooltipText = document.createElement("span");
            tooltipText.classList.add("status-tooltip-text");
            tooltipText.innerHTML = `
               A szűrő beállításával megadhatja, hogy aktív hirdetéseket szeretne látni vagy akár eladott autókat.
            `;

            // Append tooltip text inside tooltip icon
            tooltip.appendChild(tooltipText);

            // Append tooltip inside the container
            container.appendChild(tooltip);
        });
    }

    // Run on initial page load
    addTooltipToStatus();

    // Use MutationObserver to handle dynamically loaded elements
    const observer = new MutationObserver(() => addTooltipToStatus());
    observer.observe(document.body, { childList: true, subtree: true });

    // Inject Scoped CSS Styles Dynamically
    let style = document.createElement("style");
    style.innerHTML = `
        .status-tooltip-icon {
            display: inline-block;
            width: 16px;
            height: 16px;
            line-height: 20px;
            text-align: center;
            border-radius: 50%;
            background-color: black;
            color: white;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
            margin-left: 248px;
            position: relative;
			top: -36px;
        }

        .status-tooltip-text {
            visibility: hidden;
            position: absolute;
            left: 50%;
            bottom: 130%;
            background: rgba(0, 0, 0, 0.9);
            color: white;
            padding: 12px 14px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 400;
            text-align: left;
            z-index: 9999;
            max-width: 320px;
            width: max-content;
            min-width: 140px;
            white-space: normal;
            word-wrap: break-word;
            overflow-wrap: break-word;
            box-shadow: 2px 4px 12px rgba(0, 0, 0, 0.25);
            transform: translateX(-50%);
            opacity: 0;
            transition: opacity 0.3s ease-in-out, transform 0.2s ease-in-out;
            letter-spacing: 0.4px;
            word-spacing: 1px;
            line-height: 1.6;
        }

        .status-tooltip-icon:hover .status-tooltip-text {
            visibility: visible;
            opacity: 1;
            transform: translateX(-50%) translateY(-5px);
        }

        
        @media (max-width: 768px) {
            .status-tooltip-text {
                max-width: 85%;
                width: auto;
                text-align: left;
                left: auto;
                right: 0;
                transform: none;
                font-size: 12px;
                padding: 10px 12px;
            }
        }
    `;
    document.head.appendChild(style);
});



//amire in bmw-330
document.addEventListener("DOMContentLoaded", function () {
    function addCustomTooltip() {
        // Select the title element "Amire cserélném"
        let titleElement = document.querySelector(".stm-single-listing-car-replacement .title");

        // Prevent duplicate tooltips
        if (!titleElement || titleElement.parentNode.querySelector(".custom-tooltip-wrapper")) return;

        // Create a wrapper div for alignment
        let wrapper = document.createElement("div");
        wrapper.classList.add("custom-tooltip-wrapper");

        // Move the title inside the wrapper
        titleElement.parentNode.insertBefore(wrapper, titleElement);
        wrapper.appendChild(titleElement);

        // Create tooltip icon
        let tooltipIcon = document.createElement("span");
        tooltipIcon.classList.add("custom-tooltip-icon");
        tooltipIcon.innerHTML = "?";

        // Create tooltip text
        let tooltipText = document.createElement("span");
        tooltipText.classList.add("custom-tooltip-text");
        tooltipText.innerHTML = `
            A hirdető az alábbi paraméterekkel rendelkező járműre cserélné jelenlegi autóját.
            Az öné pont megfelel? Vegye fel vele a kapcsolatot!
        `;

        // Append tooltip text inside the tooltip icon
        tooltipIcon.appendChild(tooltipText);

        // Append tooltip icon next to the title inside the wrapper
        wrapper.appendChild(tooltipIcon);
    }

    // Run on initial page load
    addCustomTooltip();

    // Inject Scoped CSS Styles Dynamically
    let style = document.createElement("style");
    style.innerHTML = `
        
        .custom-tooltip-wrapper {
            display: flex;
            align-items: center;
            gap: 10px; 
        }

        
        .custom-tooltip-icon {
            display: inline-block;
            width: 20px;
            height: 20px;
            line-height: 20px;
            text-align: center;
            font-weight: bold;
            border-radius: 50%;
            background-color: black;
            color: white;
            cursor: pointer;
            font-size: 14px;
            position: relative;
            transition: background 0.3s ease;
        }

        .custom-tooltip-icon:hover {
            background-color: #333;
        }

        
        .custom-tooltip-text {
            visibility: hidden;
            position: absolute;
            left: 50%;
            bottom: 140%;
            background: rgba(0, 0, 0, 0.9);
            color: white;
            padding: 10px 12px;
            border-radius: 6px;
            font-size: 15px;
            font-weight: 400;
            text-align: left;
            z-index: 9999;
            max-width: 300px;
            width: max-content;
            min-width: 140px;
            white-space: normal;
            word-wrap: break-word;
            overflow-wrap: break-word;
            box-shadow: 2px 4px 12px rgba(0, 0, 0, 0.25);
            transform: translateX(-50%);
            opacity: 0;
            transition: opacity 0.3s ease-in-out, transform 0.2s ease-in-out;
            line-height: 1.5;
        }

        
        .custom-tooltip-icon:hover .custom-tooltip-text {
            visibility: visible;
            opacity: 1;
            transform: translateX(-50%) translateY(-5px);
        }

        
        @media (max-width: 768px) {
            .custom-tooltip-text {
                max-width: 85%;
                width: auto;
                left: auto;
                right: 0;
                transform: none;
                font-size: 12px;
                padding: 8px 10px;
            }
        }
    `;
    document.head.appendChild(style);
});


</script>
<!-- end Simple Custom CSS and JS -->
