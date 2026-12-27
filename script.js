function changeViwe() {
    var signUpBox = document.getElementById("signUpBox");
    var signInBox = document.getElementById("signInBox");

    signUpBox.classList.toggle("d-none");
    signInBox.classList.toggle("d-none");
}

function signUp() {
    var fname = document.getElementById("fname");
    var lname = document.getElementById("lname");
    var email = document.getElementById("email");
    var password = document.getElementById("password");
    var mobile = document.getElementById("mobile");
    var gender = document.getElementById("gender");

    var form = new FormData();

    form.append("fname", fname.value);
    form.append("lname", lname.value);
    form.append("email", email.value);
    form.append("password", password.value);
    form.append("mobile", mobile.value);
    form.append("gender", gender.value);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "Successfull") {
                fname.value = "";
                lname.value = "";
                email.value = "";
                password.value = "";
                mobile.value = "";
                document.getElementById("msg").innerHTML = "";
                changeViwe();
            } else {
                document.getElementById("msg").innerHTML = t;
            }
        }
    }

    r.open("POST", "SignUpProcess.php", true);
    r.send(form);

    // alert(fname.value);
    //  alert(lname.value);
    //alert(email.value);
    //alert(password.value);
    // alert(mobile.value);
    //alert(gender.value);
}

function signIn() {
    var email = document.getElementById("email2");
    var password = document.getElementById("password2");
    var rememberMe = document.getElementById("rememberMe");

    var form = new FormData();
    form.append("email", email.value);
    form.append("password", password.value);
    form.append("rememberMe", rememberMe.checked);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "Successfull") {
                window.location = "home.php";
            } else {
                document.getElementById("msg2").innerHTML = t;
            }
        }
    };

    r.open("POST", "SignInProcess.php", true);
    r.send(form);

}

var bm;

function forgotpassword() {


    var email = document.getElementById("email2");
    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;

            if (t == "Successfull") {
                alert("Verification code send to your Email. Please check the inbox.");
                var m = document.getElementById("forgotPasswordModel");
                bm = new bootstrap.Modal(m);
                bm.show();
            } else {
                alert(t);
            }

        }
    };
    r.open("GET", "ForgotPasswordProcess.php?e=" + email.value, true);
    r.send();
}


function showPassword1() {

    var np = document.getElementById("np");
    var npb = document.getElementById("npb");

    if (npb.innerHTML == "Show") {

        np.type = "text";
        npb.innerHTML = "Hide";

    } else {
        np.type = "password";
        npb.innerHTML = "Show";
    }

}


function showPassword2() {

    var rnp = document.getElementById("rnp");
    var rnpb = document.getElementById("rnpb");

    if (rnpb.innerHTML == "Show") {

        rnp.type = "text";
        rnpb.innerHTML = "Hide";

    } else {
        rnp.type = "password";
        rnpb.innerHTML = "Show";
    }



}



function resetPassword() {

    var e = document.getElementById("email2");
    var np = document.getElementById("np");
    var rnp = document.getElementById("rnp");
    var vc = document.getElementById("vc");

    var form = new FormData();
    form.append("e", e.value);
    form.append("np", np.value);
    form.append("rnp", rnp.value);
    form.append("vc", vc.value);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var text = r.responseText;

            if (text = "Successfull") {

                alert("passwod Reset successful");
                bm.hide();
            }

        }

    };
    r.open("POST", "resetPassword.php", true);
    r.send(form);

}

function signOut() {

    var r = new XMLHttpRequest();

    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            if (t == "success") {
                window.location = "home.php";
            }

        }
    };
    r.open("GET", "SignOutprocess.php", true);
    r.send();

}

function changeImage() {

    // alert("ok");

    var image = document.getElementById("profileimg");
    //file chose
    var prev0 = document.getElementById("prev0");
    //image tag

    image.onchange = function() {

        var file0 = this.files[0];
        // var file0 = this.file[0];
        var url0 = window.URL.createObjectURL(file0);
        prev0.src = url0;

    }



}

function updateProfile() {


    alert("ok");

    var fname = document.getElementById("fname");
    var lname = document.getElementById("lname");
    var mobile = document.getElementById("mobile");
    var addressline1 = document.getElementById("addline1");
    var addressline2 = document.getElementById("addline2");
    var city = document.getElementById("usercity");
    var postalcode = document.getElementById("pc");
    var image = document.getElementById("profileimg");


    var form = new FormData();
    form.append("f", fname.value);
    form.append("l", lname.value);
    form.append("m", mobile.value);
    form.append("a1", addressline1.value);
    form.append("a2", addressline2.value);
    form.append("c", city.value);
    form.append("pc", postalcode.value);
    form.append("i", image.files[0]);


    var r = new XMLHttpRequest();

    r.onreadystatechange = function() {

        if (r.readyState == 4) {
            var text = r.responseText;
            alert(text);

        }
    };

    r.open("POST", "updateaprofileProcess.php", true);
    r.send(form);

    // // alert(fname.value);
    // // alert(lname.value);

}

function changeProductImage1() {

    var image = document.getElementById("imageUploader1");
    var view = document.getElementById("prev");

    image.onchange = function() {
        var file = this.files[0];
        var url = window.URL.createObjectURL(file);
        view.src = url;
    }
}

function changeProductImage2() {

    var image = document.getElementById("imageUploader2");
    var view = document.getElementById("prev01");

    image.onchange = function() {
        var file = this.files[0];
        var url = window.URL.createObjectURL(file);
        view.src = url;
    }
}

function changeProductImage3() {

    var image = document.getElementById("imageUploader3");
    var view = document.getElementById("prev02");

    image.onchange = function() {
        var file = this.files[0];
        var url = window.URL.createObjectURL(file);
        view.src = url;
    }
}

function addProduct() {


    // alert("ok");

    var category = document.getElementById("ca");
    var brand = document.getElementById("br");
    var model = document.getElementById("mo");
    var title = document.getElementById("ti");

    var condition = 0;

    if (document.getElementById("bn").checked) {
        condition = 1;
    } else if (document.getElementById("us").checked) {
        condition = 2;

    }

    var color = 0;

    if (document.getElementById("clr1").checked) {
        color = 1;
    } else if (document.getElementById("clr2").checked) {
        color = 2;
    } else if (document.getElementById("clr3").checked) {
        color = 3;
    } else if (document.getElementById("clr4").checked) {
        color = 4;
    } else if (document.getElementById("clr5").checked) {
        color = 5;
    } else if (document.getElementById("clr6").checked) {
        color = 6;
    }

    var qty = document.getElementById("qty");
    var price = document.getElementById("cost");
    var delivery_within_colombo = document.getElementById("dwc");
    var delivery_outof_colombo = document.getElementById("doc");
    var description = document.getElementById("desc");
    var image = document.getElementById("imageUploader1");


    // alert(title.value);
    // alert(color);

    var f = new FormData();
    f.append("c", category.value);
    f.append("b", brand.value);
    f.append("m", model.value);
    f.append("t", title.value);
    f.append("co", condition);
    f.append("col", color);
    f.append("qty", qty.value);
    f.append("p", price.value);
    f.append("dwc", delivery_within_colombo.value);
    f.append("doc", delivery_outof_colombo.value);
    f.append("desc", description.value);
    f.append("img", image.files[0]);




    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var text = r.responseText;

            if (text == "success") {
                document.getElementById("msg2").innerHTML = text;
            } else {

                document.getElementById("msg").innerHTML = text;
            }
        }
    }


    r.open("POST", "addProductProcess.php", true);
    r.send(f);

}

function changeStatus(id) {

    var productId = id;
    var statusChange = document.getElementById("flexSwitchCheckChecked");
    var statusLable = document.getElementById("checkLable" + productId);

    var status;

    if (statusChange.checked) {
        status = 1;
    } else {
        status = 0;
    }

    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var text = r.responseText;

            if (text == "Deactive") {
                statusLable.innerHTML = "Make your product Activate";

            } else if (text == "Activate") {
                statusLable.innerHTML = "Make your product Deactiive";
            }

        }
    }

    r.open("GET", "statusChangeProcess.php?p=" + productId + "&S=" +
        status, true);

    r.send();
}

function addFilter() {
    // alert("addFilters");
    var search = document.getElementById("s");

    var age;
    if (document.getElementById("n").checked) {
        age = 1;
    } else if (document.getElementById("o").checked) {
        age = 2;
    } else {
        age = 0;
    }

    var qty;
    if (document.getElementById("l").checked) {
        qty = 1;
    } else if (document.getElementById("h").checked) {
        qty = 2;
    } else {
        qty = 0;
    }

    var condition;
    if (document.getElementById("b").checked) {
        condition = 1;
    } else if (document.getElementById("u").checked) {
        condition = 2;
    } else {
        condition = 0;
    }

    // alert(search.value);
    // alert(age);
    // alert(qty);
    // alert(condition);


    var form = new FormData();
    form.append("s", search.value);
    form.append("a", age);
    form.append("q", qty);
    form.append("c", condition);


    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;

            document.getElementById("sort").innerHTML = t;

        }
    }

    r.open("POST", "sortProcess.php", true);
    r.send(form);

}

function clearfilters() {
    window.location = "myProduct.php";
}

function sendId(id) {
    var id1 = id;

    var r = new XMLHttpRequest();

    r.onreadystatechange = function() {

        if (r.readyState == 4) {
            var t = r.responseText;

            if (t == "success") {
                window.location = "updateproduct.php";
            }

        }
    };

    r.open("GET", "sendProductProcess.php?id=" + id1, true);
    r.send();
}

function updateproduct() {
    var title = document.getElementById("ti");
    var qty = document.getElementById("qty");
    var cost = document.getElementById("cost");
    var delivery_within_colombo = document.getElementById("dwc");
    var delivery_outof_colombo = document.getElementById("doc");
    var descrption = document.getElementById("dese");
    var image = document.getElementById("imageUploader");


    var form = new FormData();
    form.append("t", title.value);
    form.append("qty", qty.lvalue);
    form.append("c", cost.value);
    form.append("dwc", delivery_within_colombo.value);
    form.append("doc", delivery_outof_colombo.value);
    form.append("dese", descrption.value);
    form.append("i", imagefiles[0]);

    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var r = r.responseText;
            alert(t);
        }
    };
    r.open("POST", "updaetProces.php", true);
    r.send(form);

}

//advance search

function advanceSearch(x) {
    var searchtxt = document.getElementById("s1");
    var category = document.getElementById("c1");
    var brand = document.getElementById("br1");
    var model = document.getElementById("mo1");
    var condition = document.getElementById("co1");
    var color = document.getElementById("col1");
    var priceFrom = document.getElementById("pf1");
    var priceTo = document.getElementById("pt1");

    // alert(searchtxt.value);
    // alert(category.value);
    // alert(brand.value);
    // alert(model.value);
    // alert(condition.value);
    // alert(priceFrom.value);
    // alert(priceTo.value);
    // alert(priceFrom.value);


    var form = new FormData();
    form.append("page", x);
    form.append("s", searchtxt.value);
    form.append("ca", category.value);
    form.append("b", brand.value);
    form.append("m", model.value);
    form.append("con", condition.value);
    form.append("col", color.value);
    form.append("pf", priceFrom.value);
    form.append("pt", priceTo.value);


    var r = new XMLHttpRequest();

    r.onreadystatechange = function() {

        if (r.readyState == 4) {
            var t = r.responseText;
            // alert(t);

            document.getElementById("results").innerHTML = r;
        }
    };
    r.open("POST", "advanceSearchProcess.php", true);
    r.send(form);
}
//basic search
function basicSearch(x) {


    var searchText = document.getElementById("basic_search_txt").value;
    var searchSelect = document.getElementById("basic_search_select").value;

    var form = new FormData();
    form.append("st", searchText);
    form.append("ss", searchSelect);
    form.append("page", x);

    var r = new XMLHttpRequest();

    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;
            document.getElementById("basicSearchResults").innerHTML = t;
        }
    }

    r.open("POST", "basicSearchProcess.php", true);
    r.send(form);
}

function loadmainimg() {
    var pid = id;

    var img = document.getElementById("pimg" + pid).src;
    var mainimg = document.getElementById("mainimg");

    mainimg.style.backgroundImage = "url(" + img + ")";

}

function qty_inc(qty) {

    var qty1 = qty;
    var input = document.getElementById("qtyinput");

    if (input.value < qty1) {

        var newvalue = parseInt(input.value) + 1;
        input.value = newvalue.toString();
    } else {
        alert("Maxium quantity has achieved.")
    }
}

function qty_dec() {

    var input = document.getElementById("qtyinput");


    if (input.value > qty1) {

        var newvalue = parseInt(input.value) - 1;
        input.value = newvalue.toString();
    } else {
        alert("Minimum quntity has achieved.")
    }
}

function check_val(qty) {

    var input = document.getElementById("qtyinput");

    if (input.value > qty) {
        alert("Insuficiet quantity.")
        input.value = qty;
    }
}
// watchlist

function addToWatchlist(id) {

    var wid = id;
    var icon = document.getElementById("heart");
    icon.style.color = "red";

    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;

            if (t == "success") {
                alert("New product has added to  watchlist.");
                document.getElementById("heart" + id).style.color = "red";

                window.location.reload();
            } else if (t == "success2") {
                alert("New product has remove to  watchlist.");
                document.getElementById("heart" + id).style.color = "white";

                window.location.reload();
            }

        }
    }

    r.open("GET", "addToWatcglistProcess.php?id=" + wid, true);
    r.send();
}


function deleteFromwWatchlist() {

    var pid = id;
    // alert(pid);

    var r = new XMLHttpRequest();
    r.onreadystatechange = function() {
        if (r.readyState == 4) {
            var t = r.responseText;

            if (t == "success") {
                window.location = "watchlst.php";

            } else {

                alert(t);
            }


        }
    }
    r.open("GET", "deleteWatchlistProces.php?id=" + pid, true);
    r.send();

}


// watch list

// watch list