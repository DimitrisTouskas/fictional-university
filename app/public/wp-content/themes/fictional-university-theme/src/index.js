import "../css/style.scss"

// Our modules / classes
import MobileMenu from "./modules/MobileMenu" // for small devices.
import HeroSlider from "./modules/HeroSlider" // for slide and browzing on the page.
import GoogleMap from "./modules/GoogleMap" // for google maps use.
import Search from "./modules/Search" // for live Search.
import MyNotes from "./modules/MyNotes" // for Notes
import Like from "./modules/Like" // for like function


// Instantiate a new object using our modules/classes
var mobileMenu = new MobileMenu()
var heroSlider = new HeroSlider()
const googleMap = new GoogleMap()
const search = new Search()
const myNotes = new MyNotes()
const like = new Like()