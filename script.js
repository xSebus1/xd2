const przyciskList = document.querySelectorAll(".lihihihi-button");

przyciskList.forEach(przycisk2 => {
    przycisk2.addEventListener("click", function () {
        const lihihihi = przycisk2.parentElement;
        const tekstSplitted = lihihihi.textContent.split('Wykonane');
        lihihihi.innerHTML = "<s>"  + tekstSplitted[0] +  "</s><button class='lihihihi-button'>Wykonane</button>";
    });
});