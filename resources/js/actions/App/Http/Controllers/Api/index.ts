import Auth from './Auth';
import DoctorController from './DoctorController';
import External from './External';
import LanguageController from './LanguageController';
import Mobile from './Mobile';
import PatientDocumentController from './PatientDocumentController';
import PatientProfileController from './PatientProfileController';
import SearchController from './SearchController';
import Settings from './Settings';
import UserAppointmentController from './UserAppointmentController';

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
};

export default Api;
