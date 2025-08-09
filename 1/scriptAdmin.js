$(document).ready(function() {
    $("#svg1").click(function() {
        $(".div1").toggleClass("bar");
        $(".pdp").toggleClass("bar2");
    });
});

$(document).ready(function() {
    $("#li1").click(function() {
        $(".div12 li").removeClass("activeli");
        $("#li1").addClass("activeli");
        $(".div2").hide(100);
        $("#cont1").show(100);
    })
})
$(document).ready(function() {
    $("#li2, #one").click(function() {
        $(".div12 li").removeClass("activeli");
        $("#li2").addClass("activeli");
        $(".div2").hide(100);
        $("#cont2").show(100);
    })
})
$(document).ready(function() {
    $("#li3").click(function() {
        $(".div12 li").removeClass("activeli");
        $("#li3").addClass("activeli");
        $(".div2").hide(100);
        $("#cont3").show(100);
    })
})
$(document).ready(function() {
    $("#li4").click(function() {
        $(".div12 li").removeClass("activeli");
        $("#li4").addClass("activeli");
        $(".div2").hide(100);
        $("#cont4").show(100);
    })
})
$(document).ready(function() {
    $("#li5").click(function() {
        $(".div12 li").removeClass("activeli");
        $("#li5").addClass("activeli");
        $(".div2").hide(100);
        $("#cont5").show(100);
    })
})
$(document).ready(function() {
    $("#li6").click(function() {
        $(".div12 li").removeClass("activeli");
        $("#li6").addClass("activeli");
        $(".div2").hide(100);
        $("#cont6").show(100);
    })
})


$(document).ready(function() {
    $("#but1").click(function() {
        $(".bu").removeClass("but")
        $("#but1").addClass("but");
        $(".tab").hide();
        $(".div24").show();
    })
})
$(document).ready(function() {
    $("#but2").click(function() {
        $(".bu").removeClass("but")
        $("#but2").addClass("but");
        $(".tab").hide();
        $(".div23").show();
    })
})
$(document).ready(function() {
    $("#but3").click(function() {
        $(".bu").removeClass("but")
        $("#but3").addClass("but");
        $(".tab").hide();
        $(".div25").show();
    })
})
$(document).ready(function() {
    $("#but4").click(function() {
        $(".bu").removeClass("but")
        $("#but4").addClass("but");
        $(".tab").hide();
        $(".div26").show();
    })
})

$(document).ready(function() {
    $('#x').on('click', function() {
        history.back();
    });
});

$(document).ready(function() {
    $("#retour").click(function() {
        $("#client").css({"opacity": "0", "display": "none"});
    })
})

$(document).ready(function() {
    $("#ajoutclient").click(function() {
        $("#client").css({"display": "flex"}); 
        setTimeout(function() {
            $("#client").css("opacity", "1")
        }, 300);
    });
});
$(document).ready(function() {
    $("#retour").click(function() {
        $("#client").css({"opacity": "0"}); 
        setTimeout(function() {
            $("#client").css("display", "none")
        }, 300);
    });
});



function deconnecter() {
  
    
    return confirm("Êtes-vous sûr de vouloir vous déconnecter ?");
}
