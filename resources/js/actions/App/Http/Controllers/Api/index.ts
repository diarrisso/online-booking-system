import Auth from './Auth'
import LanguageController from './LanguageController'
import PatientDocumentController from './PatientDocumentController'
import UserAppointmentController from './UserAppointmentController'
import PatientProfileController from './PatientProfileController'
import SearchController from './SearchController'
import DoctorController from './DoctorController'
import Settings from './Settings'
import Mobile from './Mobile'
import External from './External'

const Api = {
    Auth: Object.assign(Auth, Auth),
    LanguageController: Object.assign(LanguageController, LanguageController),
    PatientDocumentController: Object.assign(PatientDocumentController, PatientDocumentController),
    UserAppointmentController: Object.assign(UserAppointmentController, UserAppointmentController),
    PatientProfileController: Object.assign(PatientProfileController, PatientProfileController),
    SearchController: Object.assign(SearchController, SearchController),
    DoctorController: Object.assign(DoctorController, DoctorController),
    Settings: Object.assign(Settings, Settings),
    Mobile: Object.assign(Mobile, Mobile),
    External: Object.assign(External, External),
}

export default Api