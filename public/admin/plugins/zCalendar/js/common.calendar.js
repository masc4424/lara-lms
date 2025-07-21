var formatDate = function(dt,format){
    if (typeof format === "undefined" || format === null) { 
        format = ""; 
    }
    var d = new Date(dt),
         month = '' + (d.getMonth() + 1),
         day = '' + d.getDate(),
         year = d.getFullYear();
     if (month.length < 2) month = '0' + month;
     if (day.length < 2) day = '0' + day;
     if(format=='date_picker') {
        return  month_name(dt) + ' ' + day + ', ' + year;
     } else return [year, month, day].join('-');
};

var formatErrorMessage = function(jqXHR, exception) {
    if (jqXHR.status === 0) {
        return ('Not connected.\nPlease verify your network connection.');
    } else if (jqXHR.status == 404) {
        return ('The requested page not found. [404]');
    } else if (jqXHR.status == 500) {
        return ('Internal Server Error [500].');
    } else if (exception === 'parsererror') {
        return ('Requested JSON parse failed.');
    } else if (exception === 'timeout') {
        return ('Time out error.');
    } else if (exception === 'abort') {
        return ('Ajax request aborted.');
    } else {
        return ('Uncaught Error.\n' + jqXHR.responseText);
    } 
}

var capitalizeWords = function(str) {
    return str.replace(/\w\S*/g, function(txt){return txt.charAt(0).toUpperCase() + txt.substr(1).toLowerCase();});
}

var day_name = function(dt){
    dlist = [ "SUN", "MON", "TUE", "WED", "THU", "FRI", "SAT"];
    return dlist[dt.getDay()];
};

var month_name = function(dt){
    mlist = [ "January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December" ];
  return mlist[dt.getMonth()];
};

var month_short = function(dt){
    mlist = [ "Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec" ];
    return mlist[dt.getMonth()];
};

var datePickerBlockCheck = function(dt) {
    var currWeekDayName = moment(dt).format('ddd').toUpperCase(); var currDay = moment(dt).format('DD'); var currMonth = moment(dt).format('MM'); var currYear = moment(dt).format('Y');
    if(blockDays && blockDays.length>0) {
        for (i = 0; i < blockDays.length; i++) {
            var bd = blockDays[i]['blockday_date']+"T00:00:00";
            var blockDay = moment(bd).format('DD'); var blockMonth = moment(bd).format('MM'); var blockYear = moment(bd).format('Y'); 
            if(blockDays[i]['block_day_type']=='F') {
                if(blockDays[i]['blockday_repeat']=='Y') {
                    if(currYear>=blockYear && currMonth==blockMonth && currDay==blockDay) {
                       return[!1];
                    }    
                } else {
                    if(currYear==blockYear && currMonth==blockMonth && currDay==blockDay) {
                       return[!1];
                    }
                }
            }
        }      
    }
    if(workingHours && workingHours.length>0) {
        for(var hr=0; hr < workingHours.length; hr++) {
            if(workingHours[hr]['day_code']==currWeekDayName) {
                if(workingHours[hr]['opened']=='N') {
                    return[!1];
                }
            }
        }    
    }
    return[!0];
}

var blockCheck = function(dt) {
    var myArray = {success: true, name: '',view_message: '', message: ''};
    var currWeekDayName = moment(dt).format('ddd').toUpperCase(); var currDay = moment(dt).format('DD'); var currMonth = moment(dt).format('MM'); var currYear = moment(dt).format('Y');
    if(blockDays && blockDays.length>0) {
        for (i = 0; i < blockDays.length; i++) {
            var bd = blockDays[i]['blockday_date'];
            var blockDay = moment(bd).format('DD'); var blockMonth = moment(bd).format('MM'); var blockYear = moment(bd).format('Y'); 
            if(blockDays[i]['block_day_type']=='F') {
                if(blockDays[i]['blockday_repeat']=='Y') {
                    if(currYear>=blockYear && currMonth==blockMonth && currDay==blockDay) {
                       var myArray = {success: false, name: blockDays[i]['blockday_name'], view_message: '', 'alert_message': 'You cannot reserve any room on Holiday'}; 
                       return myArray;
                    }    
                } else {
                    if(currYear==blockYear && currMonth==blockMonth && currDay==blockDay) {
                       var myArray = {success: false, name: blockDays[i]['blockday_name'], view_message: '', 'alert_message': 'You cannot reserve any room on Holiday'}; 
                       return myArray;
                    }
                }
            }
        }      
    }
    if(workingHours && workingHours.length>0) {
        for(var hr=0; hr < workingHours.length; hr++) {
            if(workingHours[hr]['day_code']==currWeekDayName) {
                if(workingHours[hr]['opened']=='N') {
                    var name = workingHours[hr]['day_title'].toLowerCase();
                    var myArray = {success: false, name: name.charAt(0).toUpperCase() + name.slice(1), view_message: '(Closed)', 'alert_message': 'You cannot reserve any room on '+name.charAt(0).toUpperCase() + name.slice(1)}; 
                    return myArray;
                }
            }
        }    
    }
    return myArray;
}

var getWorkingTime = function() {
    var sDate = moment(tempStart).format('YYYY-MM-DD');
    var eDate = moment(tempEnd).format('YYYY-MM-DD');
    var sDay = moment(tempStart).format('DD'); var sMonth = moment(tempStart).format('MM'); var sYear = moment(tempStart).format('Y');
    var eDay = moment(tempEnd).format('DD'); var eMonth = moment(tempEnd).format('MM'); var eYear = moment(tempEnd).format('Y');
    var max_time = '8:00 PM';
    var start_min_time = '8:00 AM'; var start_max_time = '7:30 PM';
    var end_min_time = '8:30 AM'; var end_max_time = '8:00 PM';
    if(eDate>sDate) {
        start_max_time = end_max_time;
        end_min_time = start_min_time;
    }
    var sDayCode = moment(sDate).format('ddd').toUpperCase();
    var eDayCode = moment(eDate).format('ddd').toUpperCase();
    if(workingHours) {
        for(var hr=0; hr < workingHours.length; hr++) {
            if(workingHours[hr]['day_code']==sDayCode) {
                start_min_time = workingHours[hr]['start_time'];
                end_min_time = minAdded(start_min_time,5);
                start_max_time = workingHours[hr]['end_time'];
                end_max_time = minAdded(start_max_time,5);
                max_time = start_max_time;
                break;
            }
        }
        if(blockDays && blockDays.length>0) {
            for (i = 0; i < blockDays.length; i++) {
                var bd = blockDays[i]['blockday_date'];
                var blockDay = moment(bd).format('DD'); var blockMonth = moment(bd).format('MM'); var blockYear = moment(bd).format('Y'); 
                if(blockDays[i]['block_day_type']=='P') {
                    if(blockDays[i]['blockday_repeat']=='Y') {
                        if(sYear>=blockYear && sMonth==blockMonth && sDay==blockDay) {
                            start_min_time = blockDays[i]['block_start_time'];
                            end_min_time = minAdded(start_min_time,5);
                            start_max_time = blockDays[i]['block_end_time'];
                            end_max_time = minAdded(start_max_time,5);
                            max_time = start_max_time;
                            break;
                        }
                    } else {
                        if(sYear==blockYear && sMonth==blockMonth && sDay==blockDay) {
                            start_min_time = blockDays[i]['block_start_time'];
                            end_min_time = minAdded(start_min_time,5);
                            start_max_time = blockDays[i]['block_end_time'];
                            end_max_time = minAdded(start_max_time,5);
                            max_time = start_max_time;
                            break;
                        }
                    }
                }
            }
        }
        if(eDate>sDate) {
            for(var hr=0; hr < workingHours.length; hr++) {
                if(workingHours[hr]['day_code']==eDayCode) {
                    end_min_time = workingHours[hr]['start_time'];
                    start_max_time = end_max_time;
                    end_max_time = minAdded(workingHours[hr]['end_time'],5);
                    max_time = workingHours[hr]['end_time'];
                    break;
                }
            }
            if(blockDays && blockDays.length>0) {
                for (i = 0; i < blockDays.length; i++) {
                    var bd = blockDays[i]['blockday_date'];
                    var blockDay = moment(bd).format('DD'); var blockMonth = moment(bd).format('MM'); var blockYear = moment(bd).format('Y'); 
                    if(blockDays[i]['block_day_type']=='P') {
                        if(blockDays[i]['blockday_repeat']=='Y') {
                            if(eYear>=blockYear && eMonth==blockMonth && eDay==blockDay) {
                                end_min_time = blockDays[i]['block_start_time'];
                                start_max_time = end_max_time;
                                end_max_time = minAdded(blockDays[i]['block_end_time'],5);
                                max_time = blockDays[i]['block_end_time'];
                                break;
                            }
                        } else {
                            if(eYear==blockYear && eMonth==blockMonth && eDay==blockDay) {
                                end_min_time = blockDays[i]['block_start_time'];
                                start_max_time = end_max_time;
                                end_max_time = minAdded(blockDays[i]['block_end_time'],5);
                                max_time = blockDays[i]['block_end_time'];
                                break;
                            }
                        }
                    }
                }
            }
        }
    }
    setCookie("start_min_time", start_min_time, 1);
    setCookie("end_min_time",end_min_time, 1);
    setCookie("start_max_time", start_max_time, 1);
    setCookie("end_max_time",end_max_time, 1);
    setCookie("max_time",max_time, 1);
}

var dayAdded = function(date,day) {
    var ms = day*86400000;
    var current = new Date(date); 
    var new_date = formatDate(new Date(current.getTime() + ms),'date_picker'); 
    return new_date;
}

var hourAdded = function(time,hr) {
    var hours = Number(time.match(/^(\d+)/)[1]);
    var minutes = Number(time.match(/:(\d+)/)[1]);
    var ampm = time.match(/\s(.*)$/)[1];
    hours = hours + hr;
    if(hours==12 && minutes>=0 && minutes<=59) {
        if(ampm=='AM') ampm = 'PM';
        if(ampm=='PM' && minutes==0) {
            hours = 11;
            minutes = 59; 
        }
    }
    if(hours>12) hours = hours-12;
    var sHours = hours.toString();
    var sMinutes = minutes.toString();
    if(minutes<10) sMinutes = "0" + sMinutes;
    return sHours + ":" + sMinutes + " "+ampm;
}

var minAdded = function(time,min) {
    var hours = Number(time.match(/^(\d+)/)[1]);
    var minutes = Number(time.match(/:(\d+)/)[1]);
    var ampm = time.match(/\s(.*)$/)[1];
    if(hours<12 && ampm=='PM') hours = hours + 12;
    minutes = minutes + min;
    if(minutes>=60) {
        hours = hours + 1;
        minutes = minutes - 60;
    }    
    if(hours==12 && minutes>=0 && minutes<=59) {
        if(ampm=='AM') ampm = 'PM';
    }
    if(hours>12) hours = hours-12;
    var sHours = hours.toString();
    var sMinutes = minutes.toString();
    if(minutes<10) { 
        sMinutes = "0" + sMinutes; 
    }
    return sHours + ":" + sMinutes + " "+ampm;
}

var minMinus = function(time,min) {
    var hours = Number(time.match(/^(\d+)/)[1]);
    var minutes = Number(time.match(/:(\d+)/)[1]);
    var ampm = time.match(/\s(.*)$/)[1];
    if(hours<12 && ampm=='PM') hours = hours + 12;
    if(minutes<=0) {
        hours = hours - 1;
        minutes = 60;
    }
    minutes = minutes - min;    
    if(hours==12 && minutes>=0 && minutes<=59) {
        if(ampm=='AM') ampm = 'PM';
    }
    if(hours>12) hours = hours-12;
    var sHours = hours.toString();
    var sMinutes = minutes.toString();
    if(minutes<10) { 
        sMinutes = "0" + sMinutes; 
    }
    return sHours + ":" + sMinutes + " "+ampm;
}

var endTimeChange = function(startTime) {
    var sDate = new Date(tempStart);
    var eDate = new Date(tempEnd);
    if(startTime=='') {
        return '';
    } else if(eDate>sDate) {
        var endTime = moment(startTime, "HH:mm a");
        var maxTime = moment(getCookie('max_time'), "HH:mm a");
        if(endTime>maxTime) {
            return getCookie('max_time');
        } else {
            return startTime;
        }
    } else {
        var endTime = moment(hourAdded(startTime,1), "HH:mm a");
        var start_max_time = moment(getCookie('start_max_time'), "HH:mm a");
        if(endTime>start_max_time) {
            return getCookie('start_max_time');
        } else {
            return hourAdded(startTime,1);
        }
    }   
}

var endMinTimeCheck = function(startTime) {
    var sDate = new Date(tempStart);
    var eDate = new Date(tempEnd);
    if(startTime=='') {
        return '';
    } else if(eDate>sDate) {
        return getCookie('end_min_time');
    } else {
        return minAdded(startTime,30);
    }
}

var extendTime = function(s,eh,em) {
    var hours = Number(s.match(/^(\d+)/)[1]);
    var minutes = Number(s.match(/:(\d+)/)[1]);
    var ampm = s.match(/\s(.*)$/)[1];
    if(ampm=='pm' && hours<12) hours = hours + 12;
    hours = hours + Number(eh);
    minutes = minutes + Number(em);
    if(minutes==60) {
       hours = hours + 1;
       minutes = 0;
    }
    var ampm = hours >= 12 ? 'pm' : 'am';
    hours = hours % 12;
    hours = hours ? hours : 12; // the hour '0' should be '12'
    minutes = minutes < 10 ? '0'+minutes : minutes;
    return hours + ':' + minutes + ' ' + ampm;
}

var setRoom = function(room) {
    var room_cost='0.00';
    if(room['room_cost_hour']>'0.00') {
        if(room['room_cost_discount_type']=='Amount') {
            if(parseFloat(room['room_cost_discount']) > parseFloat(room['room_cost_hour']))
               room_cost = parseFloat(room['room_cost_hour']);
            else
               room_cost = parseFloat(room['room_cost_hour']) - parseFloat(room['room_cost_discount']);
        } else {
           room_cost = (parseFloat(room['room_cost_hour']) - (parseFloat(room['room_cost_hour']) / 100 * parseFloat(room['room_cost_discount'])));
        }
        room_cost = room_cost.toFixed(2);
    }
    roomId = room['id'];
    payable = (room_cost>'0.00') ? '1' : '0';
    setCookie("roomId", room['id'], 1);
    setCookie("spaceType", room['space_type'], 1);
    setCookie("roomBuilding", room['building_name'], 1);
    setCookie("roomName", room['room_name'], 1);
    setCookie("roomCapacity", room['room_capacity'], 1);
    setCookie("roomCost", room_cost, 1);
    setCookie("payable",payable, 1);
    setCookie("roomDurationHour", room['max_duration_hour'], 1);
    setCookie("roomAmenities", room['room_amenities'], 1);
    setCookie("roomIncludedAmenities", room['included_room_amenities'], 1);
    setCookie("roomOptionalAmenities", room['optional_room_amenities'], 1);
    setCookie("onlyAdminBooking", room['only_admin_booking'], 1);
    setCookie("roomReservable", room['room_reservable'], 1);
    setCookie("allowMultidaysBooking",room['allow_multidays_booking'], 1);
    return payable;
}

/* Cookie function */
function setCookie(c_name, value, exdays) {
    var exdate = new Date();
    exdate.setDate(exdate.getDate() + exdays);
    var c_value = escape(value) + ((exdays == null) ? "" : "; expires=" + exdate.toUTCString());
    document.cookie = c_name+"="+c_value+"; path=/";
}
function getCookie(c_name) {
    var i, x, y, ARRcookies = document.cookie.split(";");
    for (i = 0; i < ARRcookies.length; i++) {
        x = ARRcookies[i].substr(0, ARRcookies[i].indexOf("="));
        y = ARRcookies[i].substr(ARRcookies[i].indexOf("=") + 1);
        x = x.replace(/^\s+|\s+$/g, "");
        if (x == c_name) {
            return unescape(y);
        }
    }
}
function deleteCookie(c_name) {
    var exp = new Date();
    exp.setTime (exp.getTime() - 1);
    var c_value = getCookie(c_name);
    document.cookie = c_name+"="+c_value+"; expires=" + exp.toGMTString()+"; path=/";
}

var CurrentTimeCheck = function(field, rules, i, options) {
    var currentTime= moment();
    var sD = moment($('#start_date').val()).format('YYYY-MM-DD');
    var input_time = moment(sD+' '+field.val(), "YYYY-MM-DD HH:mm a");
    if(currentTime>input_time) {
        return "* Sorry, you cannot select any passed time";
    } else {
        return true;
    }   
}
var AvailabilityCheck = function(field, rules, i, options) {
    var bck = blockCheck(field.val());
    if(!bck['success']) {
       return "* "+bck['alert_message']; 
    } else {
        return true;
    }
}
var recuurenceCheck = function(field, rules, i, options) {
    var recurrence_available = $("input[name='recurrence_available']").val();
    var recurrence_arr =  recurrence_available.split(",");
    if(recurrence_arr.length<2) {
        return "* There should be at least 2 available dates for Recurrence Reservation";
    } else {
        return true;
    }
}
var DurationCheck = function(field, rules, i, options) {
    var startDate = formatDate(tempStart);
    var endDate = formatDate(tempEnd);
    var StartDateTime = moment(startDate+' '+$('#start_time').val(), "YYYY-MM-DD HH:mm a");
    var EndDateTime = moment(endDate+' '+field.val(), "YYYY-MM-DD HH:mm a");
    if($('#start_time').val() && field.val()) {
        var diff =  (EndDateTime.diff(StartDateTime, 'minutes'))/60;
        if(diff>getCookie('roomDurationHour'))
            return "* You cannot reserve this room for more than "+getCookie('roomDurationHour')+ " hour(s)";
    } else {
        return true;
    }
}
var AttrCheck = function(field, rules, i, options) {
    var attr = field.attr('readonly');
    if(typeof attr !== typeof undefined && attr !== false)
        return true;
    else {
        field.val('');
        return "* You have made an illigal step.";
    }
}
var ExtendTimeCheck = function(field, rules, i, options) {
    if($('#extend_min').val()<=0 && field.val()<=0)
        return "* Please enter value either Hour or Minute";
    else return true;
}
var setTotalReservations = function() {
    var recurrence_available = $("input[name='recurrence_available']").val();
    var recurrence_arr =  recurrence_available.split(",");
    $("input[name='total_reservation']").val(recurrence_arr.length);   
}
var quickReserve = function(date,time,view) {
    if(getCookie("default_date")) deleteCookie("default_date");
    if(login==0) {
        setCookie("default_date", date, 1);
        loginAccount();
        return false;
    } else if(irizerv_member==0) {
        if(is_admin==1) {
            jConfirm('You are logged in as Admin/Staff. Do you want to move admin panel?', 'Message', function(r) {
                if(r) {
                    window.location.href = adminrootpath+appname+'/manage_schedule';
                } else {
                    return false;
                }
            });
            return false;
        } else {
            $('#ModalMembershipSubscription').modal();
            return false;
        }
    }
    var start_date = date;
    tempStart = date;
    tempEnd = date;
    getWorkingTime();
    var today = moment().format('YYYY-MM-DD');
    var dispMinTime = '';
    if(getCookie("default_start_time")) {
       dispMinTime = getCookie("default_start_time");
       deleteCookie("default_start_time");
    }
    var insTime = time;
    var minTime = getCookie('start_min_time');
    var maxTime = getCookie('start_max_time');
    var st = moment(tempStart+' '+insTime, "YYYY-MM-DD HH:mm a");            
    var mnt = moment(tempStart+' '+minTime, "YYYY-MM-DD HH:mm a");
    var mxt = moment(tempStart+' '+maxTime, "YYYY-MM-DD HH:mm a");
    if(view!='month') {
        if(st<mnt) dispMinTime = minTime;
        else if(st>mxt) dispMinTime = minMinus(maxTime,'30');
        else dispMinTime = insTime;
    } else {
        if(new Date(start_date) > new Date(today)) {
            if(dispMinTime) {
                st = moment(tempStart+' '+dispMinTime, "YYYY-MM-DD HH:mm a");
                if(st<mnt) dispMinTime = minTime;
                else if(st>mxt) dispMinTime = minMinus(maxTime,'30');
            } else {
                dispMinTime = getCookie('start_min_time');
            }  
        }    
    }
    var bck = blockCheck(start_date);
    if(roomId==0 || roomId=='') {
        return false;
    } else if(new Date(start_date) < new Date(today)) {
        return false;
    } else if(getCookie('roomReservable')=='N' && is_admin==0) {
        show_toastr(3, "Warning", "This room is not reservable");
        return false;
    } else if(getCookie('onlyAdminBooking')=='Y' && is_admin==0) {
        show_toastr(3, "Warning", "This room can only be reserved by Admin.");
        return false;
    } else if(!bck['success']) {
        show_toastr(3, "Warning", bck['alert_message']);
        return false;
    } else {
        $('#meeting_form').trigger("reset");
        $('#meeting_form').validationEngine('hideAll');
        if(is_admin==1) {
            $('#booked_type_1').click();
            $("#booked_staff_for").val($("#booked_staff_for option:first").val()).trigger('change');
            $('select[name="booked_for"]').val($('select[name="booked_for"]').find(":selected").val()).trigger('change');
        }
        var day = moment(start_date).format('DD');
        var month = moment(start_date).format('MMMM');   /*month_name(new Date(start_date));*/
        var dayname=moment(start_date).format('dddd');
        var year = moment(start_date).format('YYYY')
        var full_date ='<i class="fa fa-calendar"></i> '+dayname+', '+month+ ' '+day+ ', '+year;
        var p = (getCookie('payable')==1 && is_admin==0) ? '$ '+getCookie('roomCost')+'/hour' : 'Free';
        $('#room_cost').html(p);
        $('#reservation_room').html(getCookie('roomName'));
        $('#reservation_building').html(getCookie('roomBuilding'));
        $('#reservation_date').html(full_date);
        $('#room_capacity').html(getCookie('roomCapacity'));
        $('#room_amenities').html(getCookie('roomIncludedAmenities'));
        $('#add_ons').html(getCookie('roomOptionalAmenities'));
        $('#room_operation_hours').html(getCookie('start_min_time')+' - '+getCookie('start_max_time'))
        $('#start_date').val(start_date);
        $('#start_time').val(dispMinTime);
        if(getCookie('spaceType')=='2') $('#li_room_capacity').hide();
        else $('#li_room_capacity').show();
        if(dispMinTime) {
            $('#end_time').val(endTimeChange(dispMinTime));
        }
        if(getCookie("default_end_time")) {
            st = moment(tempStart+' '+dispMinTime, "YYYY-MM-DD HH:mm a");
            var et = moment(tempStart+' '+getCookie("default_end_time"), "YYYY-MM-DD HH:mm a");
            if(et<=st) $('#end_time').val(endTimeChange(dispMinTime));
            else $('#end_time').val(getCookie("default_end_time"));
            deleteCookie("default_end_time");
        }
        setCalendarforMobile();
        if($('.add_event').prop('disabled')) $('.add_event').button('reset');
        if($('#more_option').prop('disabled')) $('#more_option').attr("disabled", false);
        $('#fullCalModal').modal();
        $('.add_event').on("click", function() {
            var addBtn = $(this);
            var moreBtn = $('#more_option');
            var submit = addBtn.val();
            $("#meeting_form").validationEngine('attach', {promptPosition: "bottomLeft", autoPositionUpdate: true, autoHideDelay: 1000,fadeDuration: 200,scrollOffset:200});
            if ($('#meeting_form').validationEngine('validate')) {
                var title = $('#title').val();
                var start_time = $('#start_time').val();
                var end_time = $('#end_time').val();
                var booked_for = '';
                var booked_type = '';
                if(is_admin==1) {
                    booked_type = $("input[name='booked_type']:checked").val();
                    if($("input[name='booked_type']:checked").val()==2) {
                        booked_for = $("select[name='booked_for']").val();
                    } else {
                        booked_for = $("select[name='booked_staff_for']").val();
                    }
                }
                var currentTime= moment();
                var input_time = moment(tempStart+' '+start_time, "YYYY-MM-DD HH:mm a");
                if(currentTime>input_time) {
                    jAlert("Sorry, you cannot select any passed time", "Message");
                    return false;
                } else if(moment(tempStart+' '+end_time, "YYYY-MM-DD HH:mm a")<=moment(tempStart+' '+start_time, "YYYY-MM-DD HH:mm a")) {
                    jAlert("End Time must be greater than Start time", "Message");
                    return false;
                } else if(title && tempStart==$('#start_date').val() && start_time && end_time) {
                    addBtn.button('loading');
                    moreBtn.attr("disabled", true);
                    $.ajax({
                        url:siteurl + "/validate_amenity_stock",
                        type:"POST",
                        dataType:"json",
                        data:{start_date:tempStart, start_time:start_time, end_date:tempStart, end_time:end_time, room_id:roomId, reservation_id:''},
                        success:function(response) {
                            if(response.length>0) {
                                jConfirm(response+' are out of stock. Do you want to continue?', 'Confirmation', function(r) {
                                    if(r) {
                                       $.ajax({
                                            url:root_path + appname + "/manage_schedule",
                                            type:"POST",
                                            dataType:"json",
                                            data:{title:title, start_date:tempStart, start_time:start_time, end_date:tempStart, end_time:end_time, room_id:roomId, payment:getCookie('roomCost'),booked_type:booked_type,booked_for:booked_for,submit:submit},
                                            success:function(response)
                                            {
                                                if(response['status']==0) {
                                                   jAlert(response['error_message'],"Message");
                                                   addBtn.button('reset');
                                                   moreBtn.attr("disabled", false);
                                                } else {
                                                    tempStart = '';
                                                    setCookie("reservation_status",response['reservation_status'], 1);
                                                    setCookie("payable",response['payable'], 1);
                                                    modalClose('fullCalModal');
                                                    $('#meeting_form').trigger("reset");
                                                }        
                                            }
                                        });
                                    } else {
                                        addBtn.button('reset');
                                        moreBtn.attr("disabled", false);
                                    }
                                });
                            } else {
                                $.ajax({
                                    url:root_path + appname + "/manage_schedule",
                                    type:"POST",
                                    dataType:"json",
                                    data:{title:title, start_date:tempStart, start_time:start_time, end_date:tempStart, end_time:end_time, room_id:roomId, payment:getCookie('roomCost'),booked_type:booked_type,booked_for:booked_for,submit:submit},
                                    success:function(response)
                                    {
                                        if(response['status']==0) {
                                           jAlert(response['error_message'],"Message");
                                           addBtn.button('reset');
                                           moreBtn.attr("disabled", false);
                                        } else {
                                            tempStart = '';
                                            setCookie("reservation_status",response['reservation_status'], 1);
                                            setCookie("payable",response['payable'], 1);
                                            modalClose('fullCalModal');
                                            $('#meeting_form').trigger("reset");
                                        }        
                                    }
                                });
                            }
                        }
                    })
                }
            }
        }); 
    }
}

var cancelSchedule = function(id,recurrence_delete) {
    if (typeof recurrence_delete === "undefined" || recurrence_delete === null) { 
        recurrence_delete = "false"; 
    }
    $.ajax({
        url:siteurl + "ajax_change_booking_status/"+id,
        type:"POST",
        dataType: "json",
        data:{booking_status:'Canceled',recurrence_delete:recurrence_delete},
        success:function(response_one) {
            if(response_one['suceess']=='1') {
                if(getCookie('enable_calendar')==1) { 
                    calendar.fullCalendar('refetchEvents');
                }
                $.ajax({
                    url:siteurl + "send_booking_status_mail",
                    type:"POST",
                    dataType: "json",
                    data:{reservation_id:id,response:'1',recurrence_delete:recurrence_delete},
                    success:function(response_two) {
                        if(response_two['status']=='Hold') {
                            show_toastr(1, "Info", "Your cancel request is pending for approval.");        
                        } else {
                            show_toastr(4, "Success", "Reservation Canceled successfully.");
                        }
                        $('#loader').hide();
                        $('#calendar').css('opacity','1');
                    },
                    error: function (XMLHttpRequest, Exception) {
                    }
                });
            } else {
                show_toastr(3, "Error", response_one['msg']);
                $('#loader').hide();
                $('#calendar').css('opacity','1');
            }
        }
    });    
}

var RoomInfo = function(room_id,room_name) {
    var w_height = jQuery(window).height() - 70; /* get window height*/
    $(".media-frame-room").css("height", w_height); /* set the iframe height */
    jQuery("body").addClass("modal-open");
    $("#room_details").find(".custom-modal-title").html(room_name);
    $("#room_details").show();
    $(".media-frame-room").contents().empty();
    jQuery(".loadingMediaItems").show();
    var browse_frame_src = siteurl +'room_details/'+room_id ;
    jQuery(".media-frame-room").attr('src',browse_frame_src ); 
    setTimeout(function(){ 
            jQuery(".loadingMediaItems").fadeOut( "slow", function() {
    }); }, 2000);
}

var getMembershipCharge = function(id,allowMultidays,html) {
    if (typeof html === "undefined" || html === null) { 
        html = ""; 
    }
    var room_charge = '0.00';
    var room_day_charge = '0.00';
    var actual_room_charge = '0.00';
    var discount = '0.00';
    $.ajax({
        url: siteurl+'ajax_load_membershipwise_room_charge/'+id,
        type: "GET",
        async: true,
        dataType:"json",
        success: function(data) {
            for (i = 0; i < data.length; i++) {
                room_charge = data[i]['room_charge'];
                if(data[i]['room_charge_discount_type']=='Amount') {
                    discount = data[i]['room_charge_discount_amount_percentage'];
                    actual_room_charge = data[i]['room_charge'] - data[i]['room_charge_discount_amount_percentage'];
                } else {
                    discount = ((data[i]['room_charge']/100)*data[i]['room_charge_discount_amount_percentage']).toFixed(2);
                    actual_room_charge = data[i]['room_charge'] - (data[i]['room_charge']/100)*data[i]['room_charge_discount_amount_percentage'];
                }
                html+= '<tr>';
                html+= '<td>'+data[i]['membership_name']+'</td>';
                if(discount>'0.00') {
                   html+= '<td>$ '+actual_room_charge.toFixed(2)+'  <strike class="text-red">$ '+room_charge+'</strike></td>'; 
                } else {
                   html+= '<td>$ '+actual_room_charge.toFixed(2)+'</td>'; 
                }
                if(allowMultidays=='Y') {
                    if(data[i]['room_charge_discount_type']=='Amount') {
                        discount = data[i]['room_charge_discount_amount_percentage'];
                        actual_room_charge = data[i]['room_day_charge'] - data[i]['room_charge_discount_amount_percentage'];
                    } else {
                        discount = ((data[i]['room_day_charge']/100)*data[i]['room_charge_discount_amount_percentage']).toFixed(2);
                        actual_room_charge = data[i]['room_day_charge'] - (data[i]['room_day_charge']/100)*data[i]['room_charge_discount_amount_percentage'];
                    }
                    if(discount>'0.00' && room_day_charge!='0.00') {
                       html+= '<td>$ '+actual_room_charge.toFixed(2)+'  <strike class="text-red">$ '+room_day_charge+'</strike></td>'; 
                    } else {
                       html+= '<td>$ '+actual_room_charge.toFixed(2)+'</td>'; 
                    }
                }
                html+= '</tr>';
            }
            $('#membership_room_charge_table').html(html);
        }
    });
    return html;
}

var getMemberRoomCharge = function() {
    var booking_type = $("input[name='booked_type']:checked").val();
    if(booking_type==2) {
        $('#room_cost').html('<i class="fa fa-spinner fa-spin"></i>');
        var membership_id = $('select[name="booked_for"]').find(":selected").attr('membership_id');
        if(membership_id>0) {
            $.ajax({
                url: root_path + appname + '/ajax_member_room_charge/'+getCookie('roomId'),
                type: "POST",
                async: true,
                dataType:"text",
                data:{membership_id:membership_id},
                success: function(response) {
                    $('#room_cost').html(response);
                }
            });
        }    
    } else {
        $('#room_cost').html('Free'); 
    }
}

var changeAmenitiesRecords = function(room_id,membership_id) {
    if (typeof membership_id === "undefined" || membership_id === null) { 
        membership_id = '0'; 
    }
    var booking_type = $("input[name='booked_type']:checked").val();
    if(is_admin==1 && booking_type==2) {
        membership_id = $('select[name="booked_for"]').find(":selected").attr('membership_id');
    }
    $.ajax({
        url:siteurl + "ajax_amenity_change_by_room/"+room_id,
        type:"POST",
        dataType:"HTML",
        data:{membership_id:membership_id},
        success:function(grid_html) { 
          $("#amenity").html(grid_html);
        }
    });
}

var load_operation_hours = function() {
    $('#load_operation_hours').html('<tr><td colspan="2"><i class="fa fa-spinner fa-spin"></i> Loading...</td></tr>');
    var cDay = moment().format('ddd').toUpperCase();
    var html = '';
    if(workingHours) {
        for(var h=0; h < workingHours.length; h++) {
            html += '<tr><td>';
            if(workingHours[h]['day_code']==cDay) html += '<b>';
            html += workingHours[h]['day_title'];
            if(workingHours[h]['day_code']==cDay) html += '</b>';
            html += '</td><td>';
            if(workingHours[h]['day_code']==cDay) html += '<b>';  
            if(workingHours[h]['opened']=='N') html += '<span class="text-red">CLOSED</span>'; 
            else html += workingHours[h]['start_time']+' - '+workingHours[h]['end_time'];
            if(workingHours[h]['day_code']==cDay) html += '</b>';
            html += '</td></tr>';
        }
    }
    setTimeout(function(){
       $('#load_operation_hours').html(html); 
    }, 200);
}

var modalCloseRedirect = function(id,redirect_url) {
    if (typeof redirect_url === "undefined" || redirect_url === null) { 
        redirect_url = ""; 
    }
    $('#'+id+'_close').click();
    $('#loader').show();
    $('#calendar').css('opacity','0.2');
    if(getCookie('enable_calendar')==1) { 
        if($('#calendar .fc-toolbar').length)
        calendar.fullCalendar('refetchEvents');
    }
    setTimeout(function(){ 
        $('#loader').hide();
        $('#calendar').css('opacity','1');
    }, 3000);
    if(redirect_url) {
        //window.location.href = root_path + appname + '/' + redirect_url;
        window.location.href = redirect_url;
    }
}

var modalClose = function(id,redirect_url) {
    if (typeof redirect_url === "undefined" || redirect_url === null) { 
        redirect_url = ""; 
    }
    if(getCookie('reservation_status')=='Awaiting_Payment') {
        if(getCookie('payable')==1) {
            window.location.href = root_path + appname + '/manage_payment';
        } else {
            $('#'+id+'_close').click();
            $('#loader').show();
            $('#calendar').css('opacity','0.2');
            $.ajax({
                url:root_path + appname + '/manage_payment/free_checkout',
                type:"POST",
                dataType: "text",
                data:{submit_payment:1},
                success:function(response) {
                    if(getCookie('enable_calendar')==1) { 
                        calendar.fullCalendar('refetchEvents');
                    }
                    setTimeout(function(){ 
                        $('#loader').hide();
                        $('#calendar').css('opacity','1');
                        show_toastr(4, "Success", response);
                        if(redirect_url) {
                            window.location.href = root_path + appname + '/' + redirect_url;
                        }
                    }, 2000);
                },
                error: function (XMLHttpRequest, Exception) {
                    var err_msg = formatErrorMessage(XMLHttpRequest,Exception);
                    show_toastr(3, "Error", err_msg);
                }
            });
        }    
    } else {
        $('#'+id+'_close').click();
        $('#loader').show();
        $('#calendar').css('opacity','0.2');
        $.ajax({
            url:siteurl + 'send_booking_status_mail',
            type:"POST",
            dataType: "text",
            success:function(response) {
                setTimeout(function(){ 
                    $('#loader').hide();
                    $('#calendar').css('opacity','1');
                    show_toastr(4, "Success", response);
                    if(redirect_url) {
                        window.location.href = root_path + appname + '/' + redirect_url;
                    }
                }, 2000);
            },
            error: function (XMLHttpRequest, Exception) {
                var err_msg = formatErrorMessage(XMLHttpRequest,Exception);
                show_toastr(3, "Error", err_msg);
            }
        });  
    }
}