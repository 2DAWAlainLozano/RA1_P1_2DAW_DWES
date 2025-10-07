/*
function loadSection(section){
    document.getElementById(section).style.display = 'block';
    document.querySelectorAll('section').forEach(sec => {
        sec_state = sec.style.display;
        if(sec_state == 'block' & sec.id != section){
            sec.style.display = 'none';
        }
    })
}
*/

/*
sections = [];

document.querySelectorAll('section').forEach(element => {
    sections.push(element.id);
});

function loadSection(section){
    sections.forEach(element => {
        if(element != section){
            document.getElementById(element).style.display = 'none';
        }else{
            document.getElementById(element).style.display = 'block';
        }
    })
}
*/

let default_section = 'profile';
let temp_section = default_section;

document.getElementById('bprofile').addEventListener("click", function() {
    loadSection('profile');
});

document.querySelectorAll('section').forEach(element => {
    if(element.id == default_section){
        element.style.display = 'block';
    }else{
        element.style.display = 'none';
    }
});

function loadSection(section){
    document.getElementById(temp_section).style.display = 'none';
    document.getElementById(section).style.display = 'block';
    temp_section = section;
}
