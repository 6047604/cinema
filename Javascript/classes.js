export default class Movies{

    async getAllMovies() {
        if(localStorage.getItem('films')== null ||
            localStorage.getItem('films')== undefined) {

                const url = "/MBOCinema/Groep-5/retrieveData.php";
            try{
                const response = await fetch(url);

                if (!response.ok){
                    throw new Error("Could not get data from page");
                }

                let json = await response.json();
                localStorage.setItem('films', JSON.stringify(json));
                console.log('saved data');
                
            }catch (error){
                console.log(error);
            }
        }
    }
}

