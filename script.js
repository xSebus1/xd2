const dodajDoKazdegoButtona = () =>{
    const liST = document.querySelectorAll("ul > li")

    for(let el of liST){
        el.children[0].addEventListener("click", ()=>{
            el.style.textDecorationLine = "line-through"
        })
    }
}

dodajDoKazdegoButtona();

document.querySelector(".przycisk-dodaj").addEventListener("click", (e) =>{


    const wartosc = document.querySelector('#selekt').value

    if (wartosc != null && wartosc.trim().length > 0) {
        const nowyEl = `<li> ${wartosc} <button class='lihihihi-button'>Wykonane</button></li>`

        document.querySelector("ul").innerHTML += nowyEl
    
        const input = document.querySelector('#selekt');
        input.value = '';
        dodajDoKazdegoButtona();
    }
})

