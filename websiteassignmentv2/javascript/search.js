

    async function searchSet() {
      const query = document.getElementById('searchInput').value;   //search value in textbox
      const resultsDiv = document.getElementById('results');
      resultsDiv.innerHTML = 'Searching...';

      try {
        const response = await fetch(`https://rebrickable.com/api/v3/lego/sets/?search=${encodeURIComponent(query)}`, {
          headers: {
            'Authorization': `key ${API_KEY}`
          }
        });    //trying to fetch data from the api inputting the search value

        const data = await response.json();
        resultsDiv.innerHTML = '';

        if (data.results.length === 0) {
          resultsDiv.textContent = 'No results found.';
          return;    //error
        }

        //generating results from the API
        data.results.forEach(set => {
          const card = document.createElement('div');
          card.className = 'set-card';
          card.innerHTML = `
            <h3>${set.name}</h3>
            <p><strong>Set Number:</strong> ${set.set_num}</p>   
            <p><strong>Year:</strong> ${set.year}</p>
            <p><strong>Parts:</strong> ${set.num_parts}</p>
            <img src="${set.set_img_url}" alt="${set.name}">
          `; //set name, number, year of realse, part number and image url are then generated HTML
          resultsDiv.appendChild(card);
        });
      } catch (error) {
        resultsDiv.textContent = 'An error occurred while fetching data.';
        console.error(error);   //error
      }
    }