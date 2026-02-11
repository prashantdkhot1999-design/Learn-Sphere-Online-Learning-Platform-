//start middle header js
function showData()
{
   document.querySelector('.middleHeader').classList.add('show');
}
//end middle header js





//Start Notification javascript code
function ShowNotification()
{
   document.querySelector('.notification-container').classList.add('CallNotification');
}

function RemoveNotification()
{
   document.querySelector('.notification-container').classList.remove('CallNotification');
}
//end notification js code





//Start Feedback javascript code
function showFeedBack()
{
   document.querySelector('.inner-container').classList.add('showFeed');
}

function removeFeedback()
{
   document.querySelector('.inner-container').classList.remove('showFeed');
}
//end feedback js code



//Start Feedback javascript code
function ShowViewFeedBack()
{
   document.querySelector('.view-feedback').classList.add('ShowViewFeed');
}

function RemoveViewFeedBack()
{
   document.querySelector('.view-feedback').classList.remove('ShowViewFeed');
}
//end feedback js code



//Start help javascript code


//end feedback js code



//Start view profile javascript code
function viewProfile()
{
   document.querySelector('.profile-container').classList.add('showProfile');
}

function closeProfile()
{
   document.querySelector('.profile-container').classList.remove('showProfile');
}
//end view profile js code


function disableTextbox()
{
	document.getElementById('profupd').removeAttribute('readonly');
	document.getElementById('profupd2').removeAttribute('readonly');
	document.getElementById('profupd3').removeAttribute('readonly');
}
		

function showUpdate() 
{
  var x = document.getElementById("myBtn");
  if (x.style.display == "none") 
  {
    x.style.display = "block";
  } 
  else 
  {
    x.style.display = "none";
  }
}






//Start view profile javascript code
function showChangePassd()
{
   document.querySelector('.Main-passd-container').classList.add('showpasswd');
}

function closeChangePassd()
{
   document.querySelector('.Main-passd-container').classList.remove('showpasswd');
}
//end view profile js code
