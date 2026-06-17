<!-- MUSIC WIDGET -->

<div class="fixed bottom-5 right-5 z-50">

<!-- BUTTON -->

<button
    id="musicBtn"
    class="w-14 h-14 rounded-full bg-[#8D7AA8] text-white shadow-xl flex items-center justify-center text-2xl transition hover:scale-110">

    🎵

</button>

<!-- PANEL -->

<div
    id="musicPanel"
    class="hidden absolute bottom-16 right-0 w-64 bg-white/90 backdrop-blur-xl border border-purple-100 rounded-3xl shadow-xl p-4">

    <h3 class="text-[#705D8A] font-semibold mb-3">
        🐈 Music Player
    </h3>

    <button
        id="toggleMusic"
        class="w-full bg-[#8D7AA8] text-white py-2 rounded-xl mb-3">

        Pause

    </button>

    <select
        id="musicSelect"
        class="w-full border border-purple-200 rounded-xl p-2 mb-3">

        <option value="assets/music/Mine .mp3">
            🎀 Mine
        </option>

        <option value="assets/music/Mood .mp3">
            ☁️ Mood
        </option>

        <option value="assets/music/Sweet .mp3">
            🌷 Sweet
        </option>

    </select>

    <div>

        <label class="text-xs text-gray-500">
            Volume
        </label>

        <input
            type="range"
            id="volumeControl"
            min="0"
            max="100"
            value="15"
            class="w-full">

    </div>

</div>

</div>

<audio id="bgMusic" loop></audio>

<style>

#musicBtn{
    animation:floatMusic 3s ease-in-out infinite;
}

@keyframes floatMusic{

    0%{
        transform:translateY(0);
    }

    50%{
        transform:translateY(-5px);
    }

    100%{
        transform:translateY(0);
    }

}

</style>

<script>

const musicBtn = document.getElementById("musicBtn");
const musicPanel = document.getElementById("musicPanel");

const audio = document.getElementById("bgMusic");
const toggleBtn = document.getElementById("toggleMusic");
const musicSelect = document.getElementById("musicSelect");
const volumeControl = document.getElementById("volumeControl");

/* PANEL */

musicBtn.addEventListener("click",(e)=>{

    e.stopPropagation();

    musicPanel.classList.toggle("hidden");

});

document.addEventListener("click",()=>{

    musicPanel.classList.add("hidden");

});

musicPanel.addEventListener("click",(e)=>{

    e.stopPropagation();

});

/* DEFAULT */

audio.src =
localStorage.getItem("selectedSong")
|| "assets/music/Mine .mp3";

audio.volume =
localStorage.getItem("musicVolume")
|| 0.15;

/* SELECT */

musicSelect.value = audio.src;

/* VOLUME */

volumeControl.value = audio.volume * 100;

volumeControl.addEventListener("input",()=>{

    audio.volume = volumeControl.value / 100;

    localStorage.setItem(
        "musicVolume",
        audio.volume
    );

});

/* POSITION */

const savedTime =
localStorage.getItem("musicTime");

audio.addEventListener("loadedmetadata",()=>{

    if(savedTime){

        audio.currentTime =
        parseFloat(savedTime);

    }

});

/* SAVE POSITION */

setInterval(()=>{

    localStorage.setItem(
        "musicTime",
        audio.currentTime
    );

},1000);

/* PLAY STATUS */

if(
    localStorage.getItem("musicPlaying")
    !== "false"
){

    audio.play().catch(()=>{});

}

/* BUTTON TEXT */

if(
    localStorage.getItem("musicPlaying")
    === "false"
){

    toggleBtn.innerText = "Play";

}else{

    toggleBtn.innerText = "Pause";

}

/* PLAY PAUSE */

toggleBtn.addEventListener("click",()=>{

    if(audio.paused){

        audio.play();

        toggleBtn.innerText = "Pause";

        localStorage.setItem(
            "musicPlaying",
            "true"
        );

    }else{

        audio.pause();

        toggleBtn.innerText = "Play";

        localStorage.setItem(
            "musicPlaying",
            "false"
        );

    }

});

/* CHANGE SONG */

musicSelect.addEventListener("change",()=>{

    audio.src = musicSelect.value;

    localStorage.setItem(
        "selectedSong",
        musicSelect.value
    );

    localStorage.setItem(
        "musicTime",
        0
    );

    audio.play();

    toggleBtn.innerText = "Pause";

    localStorage.setItem(
        "musicPlaying",
        "true"
    );

});

/* AUTOPLAY FIX */

document.addEventListener("click",()=>{

    if(
        audio.paused &&
        localStorage.getItem("musicPlaying")
        !== "false"
    ){

        audio.play();

    }

},{once:true});

</script>
