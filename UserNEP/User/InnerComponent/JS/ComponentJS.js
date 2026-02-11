/*SearchVideo JavaScript code start*/	
		function searchData()
		{
			const input = document.getElementById("filter").value.toUpperCase();
			
			const container = document.getElementById('video-list');
			
			 const videos = container.getElementsByClassName('main-video-form');
	         
			  
			  for(let i=0; i<videos.length;i++)
			  {
				let title = videos[i].querySelector(".video-title h3");
		       
				
				if(title.innerText.toUpperCase().indexOf(input) > -1)
				{
					videos[i].style.display = "";
				}
				else
				{
					videos[i].style.display = "none";
				}
						
				
				
			  }
		}
/*SearchVideo JavaScript code End*/

