$(document).ready(function(){
    $("#shared-content").load("header.html");
});

$(document).ready(function() {
    var map = L.map('map1').setView([-22.5415, 45.3973], 12);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    var marker = L.marker([-22.5415, 45.3973]).addTo(map)
      .bindPopup('Parc National')
      .openPopup();
});

$(document).ready(function() {
    var map = L.map('map2').setView([-22.5470, 45.4020], 12);

    var satelliteLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
      attribution: '&copy; <a href="https://www.esri.com/">Esri</a>, Earthstar Geographics',
      maxZoom: 18
    }).addTo(map);

    var marker = L.marker([-22.5470, 45.4020]).addTo(map)
      .bindPopup('Parc National')
      .openPopup();
});

$(document).ready(function() {
    $(".cache").click(function() {
        $(".divc").css("z-index, 10");
        $(".cache").css({"opacity": "0", "display": "none"});
        $(".x").css({"display": "block", "opacity": "1"});
        
    });
});
$(document).ready(function() {
    $(".x").click(function() {
        $(".divc").css("z-index, -10");
        $(".x").css({"opacity": "0", "display": "none"});
        $(".cache").css({"display": "flex", "opacity": "1"});
        
    });
});

$(document).ready(function() {
    $("#sat").click(function() {
        $("#car").removeClass("activebut");
        $("#sat").addClass("activebut");
        $(".mapcar").removeClass("activecart");
        $(".mapsat").addClass("activecart");
    });
});
$(document).ready(function() {
    $("#car").click(function() {
        $("#sat").removeClass("activebut");
        $("#car").addClass("activebut");
        $(".mapsat").removeClass("activecart");
        $(".mapcar").addClass("activecart");
    });
});

$(document).ready(function() {
    $("#svg1").click(function() {
        $(".div13").css({"width": "100vw"});
        $("body").css("overflow-y", "hidden");
        $(".div1").removeClass("blur");
        
    });
});
$(document).ready(function() {
    $("#compte").click(function() {
        $(".div13").css({"width": "100vw"});
        $("body").css("overflow-y", "hidden");
        $(".div1").removeClass("blur");
    });
});

$(document).ready(function() {
    $("#svg2, #cont").click(function() {
        $(".div13").css({"width": "0px"});
        $("body").css("overflow-y", "visible");
        $(".div1").addClass("blur");
        
    });
});

$(document).ready(function() {
    $(".div13").click(function(event) {
        if (!$(event.target).closest(".div131").length) {
            $(".div13").css({"width": "0px"});
            $("body").css("overflow-y", "visible");
            $(".div1").addClass("blur");
        }
    });
})

$(document).ready(function() {
    $("#svg4").click(function() {
        $(".inscription").css({"opacity": "0"}); 
        setTimeout(function() {
            $(".inscription").css("display", "none")
        }, 300);
    });
});

$(document).ready(function() {
    $(".inscription").click(function(event) {
        if (!$(event.target).closest(".i1").length) {
            $(".inscription").css("opacity", "0");
            setTimeout(function() {
                $(".inscription").css("display", "none")
            }, 300);
        };
    });
})

$(document).ready(function() {
    $("#inscription").click(function() {
        $(".inscription").css({"display": "flex"}); 
        setTimeout(function() {
            $(".inscription").css("opacity", "1")
        }, 300);
    });
});

$(document).ready(function() {
    $("#connexion").click(function() {
        $(".connexion").css({"display": "flex"}); 
        setTimeout(function() {
            $(".connexion").css("opacity", "1")
        }, 300);
    });
});

$(document).ready(function() {
    $("#svg3").click(function() {
        $(".connexion").css({"opacity": "0"}); 
        setTimeout(function() {
            $(".connexion").css("display", "none")
        }, 300);
    });
});

$(document).ready(function() {
    $(".connexion").click(function(event) {
        if (!$(event.target).closest(".i1").length) {
            $(".connexion").css("opacity", "0");
            setTimeout(function() {
                $(".connexion").css("display", "none")
            }, 300);
        };
    });
})

$(document).ready(function() {
    $("#connexion2").click(function() {
        $(".inscription").css({"opacity": "0"}); 
        setTimeout(function() {
            $(".inscription").css("display", "none")
        }, 300);
        $(".connexion").css({"display": "flex"}); 
        setTimeout(function() {
            $(".connexion").css("opacity", "1")
        }, 300);
    });
})  

$(document).ready(function() {
    $("#inscription2").click(function() {
        $(".connexion").css({"opacity": "0"}); 
        setTimeout(function() {
            $(".connexion").css("display", "none")
        }, 300);
        $(".inscription").css({"display": "flex"}); 
        setTimeout(function() {
            $(".inscription").css("opacity", "1")
        }, 300);
    });
});

$(document).ready(function() {
    $(".u1 li").click(function() {
        $(".div311").removeClass("active");
        $(".u1 li").removeClass("liactive");
        
    });
});

$(document).ready(function() {
    $("#Onglet1").click(function() {
        $("#o1").addClass("active");
        $("#Onglet1").addClass("liactive");
    });
});
$(document).ready(function() {
    $("#Onglet2").click(function() {
        $("#o2").addClass("active");
        $("#Onglet2").addClass("liactive");
    });
});
$(document).ready(function() {
    $("#Onglet3").click(function() {
        $("#o3").addClass("active");
        $("#Onglet3").addClass("liactive");
    });
});
$(document).ready(function() {
    $("#Onglet4").click(function() {
        $("#o4").addClass("active");
        $("#Onglet4").addClass("liactive");
    });
});
function deconnecter() {
 
    return confirm("Êtes-vous sûr de vouloir vous déconnecter ?");
}

