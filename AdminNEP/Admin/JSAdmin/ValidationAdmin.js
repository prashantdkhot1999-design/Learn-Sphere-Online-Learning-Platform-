function formValidate()
{
	  
	  
	  var course = document.getElementById('course').value;
	  var year = document.getElementById('year').value;
	  var university = document.getElementById('university').value;
	  var syllabus = document.getElementById('syllabuscopy').value;
	  
	  
	  // select validation
	  if(course==""){
		  alert("please select course");
		  return false;
	  }
	  
		
	// year validation
	 if(year==""){
		 alert("please enter year");
		  return false;
	 }
	 
	 if(year.length>4 || year.length<4){
		 alert("please enter valid year");
		  return false;
	 }
	 
	 
	//university validation
	if(university==""){
		alert("please enter university");
		  return false;
	}
	if(university.length<5){
		alert("please enter correct university");
		  return false;
	}
	
	//file validation
	if(syllabus==""){
		alert("please select pdf");
		  return false;
	}
} 



//Video's validation Starts here

function form1Validate()
{
	  
	  
	  var title = document.getElementById('title').value;
	  var course = document.getElementById('course').value;
	  var sem = document.getElementById('sem').value;
	  var year = document.getElementById('year').value;
	  var video = document.getElementById('video').value;
	  var creator = document.getElementById('creator').value;
	  var link = document.getElementById('link').value;
	  var steps = document.getElementById('steps').value;
	  
	    // Title validation
	  if(title=="")
	  {
		  alert("please select title");
		  return false;
	  }
	  if(title.length<4 || title.length>80)
	  {
		 alert("please enter valid Title");
		 return false;
	  }
	 
	  
	   // select validation
	  if(course=="")
	  {
		  alert("please select course");
		  return false;
	  }
	  
	  	 // sem validation
	  if(sem=="")
	  {
		  alert("please select sem");
		  return false;
	  }
	  
	  // year validation
	 if(year=="")
	 {
		 alert("please enter year");
		  return false;
	 }
	 
	 if(year.length>4 || year.length<4)
	 {
		 alert("please enter valid year");
		  return false;
	 }
	 
	  // Video validation
	  if(video=="")
	  {
		  alert("please select video");
		  return false;
	  }
	  
	   // Creator validation
	  if(creator=="")
	  {
		  alert("please select creator");
		  return false;
	  }
	  
	   // link validation
	  if(link=="")
	  {
		  alert("please select link");
		  return false;
	  }
	  
	   // steps validation
	  if(steps=="")
	  {
		  alert("please select steps");
		  return false;
	  }

}



//Notes validation Starts here

function form2Validate()
{
	  
	  
	  var subject = document.getElementById('subject').value;
	  var course = document.getElementById('course').value;
	  var year = document.getElementById('year').value;
	  var sem = document.getElementById('sem').value;
	  var university = document.getElementById('university').value;
	  var notes = document.getElementById('notes').value;
	  var creator = document.getElementById('creator').value;
	  
	  
	  // select validation
	  if(subject=="")
	  {
		  alert("please select subject");
		  return false;
	  }
	  
	  // course validation
	  if(course=="")
	  {
		  alert("please select course");
		  return false;
	  }
	  
	  // year validation
	 if(year=="")
	 {
		 alert("please enter year");
		  return false;
	 }
	 
	 if(year.length>4 || year.length<4)
	 {
		 alert("please enter valid year");
		  return false;
	 }
	  
	  // sem validation
	  if(sem=="")
	  {
		  alert("please select sem");
		  return false;
	  }
	  
	  //university validation
	if(university=="")
	{
		alert("please enter university");
		  return false;
	}
	if(university.length<4)
	{
		alert("please enter correct university");
		  return false;
	}
	
	// notes validation
	  if(notes=="")
	  {
		  alert("please select Notes");
		  return false;
	  }
	  
	   // Creator validation
	  if(creator=="")
	  {
		  alert("please select creator");
		  return false;
	  }
	  if(creator.length<4)
	{
		alert("please enter correct creator");
		  return false;
	}
}




//Notification validation Starts here

function form3Validate()
{
	  
	  
	  var notifcn = document.getElementById('notifcn').value;
	  
	  
	  // Notification validation
	  if(notifcn=="")
	  {
		  alert("please select Notification");
		  return false;
	  }
	  if(notifcn.length<4 || notifcn.length>150)
	  {
		 alert("please enter valid Notification");
		 return false;
	  }
}


//QP validation Starts here

function form4Validate()
{
	  
	  
	  var subject = document.getElementById('subject').value;
	  var course = document.getElementById('course').value;
	  var year = document.getElementById('year').value;
	  var sem = document.getElementById('sem').value;
	  var university = document.getElementById('university').value;
	  var qp = document.getElementById('qp').value;
	  
	  
	  // select validation
	  if(subject=="")
	  {
		  alert("please select subject");
		  return false;
	  }
	  
	  // course validation
	  if(course=="")
	  {
		  alert("please select course");
		  return false;
	  }
	  
	  // year validation
	 if(year=="")
	 {
		 alert("please enter year");
		  return false;
	 }
	 
	 if(year.length>4 || year.length<4)
	 {
		 alert("please enter valid year");
		  return false;
	 }
	  
	  // sem validation
	  if(sem=="")
	  {
		  alert("please select sem");
		  return false;
	  }
	  
	  //university validation
	if(university=="")
	{
		alert("please enter university");
		  return false;
	}
	if(university.length<4)
	{
		alert("please enter correct university");
		  return false;
	}
	
	// notes validation
	  if(qp=="")
	  {
		  alert("please select QP");
		  return false;
	  }
}