import AppointmentController from './AppointmentController';
import AuthController from './AuthController';
import Doctor from './Doctor';
import DocumentController from './DocumentController';
import FamilyMemberController from './FamilyMemberController';
import MessageController from './MessageController';
import PrivacyController from './PrivacyController';
import ProfileController from './ProfileController';
import VideoConferenceController from './VideoConferenceController';

const Mobile = {
    AuthController: Object.assign(AuthController, AuthController),
    AppointmentController: Object.assign(AppointmentController, AppointmentController),
    DocumentController: Object.assign(DocumentController, DocumentController),
    ProfileController: Object.assign(ProfileController, ProfileController),
    MessageController: Object.assign(MessageController, MessageController),
    FamilyMemberController: Object.assign(FamilyMemberController, FamilyMemberController),
    VideoConferenceController: Object.assign(VideoConferenceController, VideoConferenceController),
    PrivacyController: Object.assign(PrivacyController, PrivacyController),
    Doctor: Object.assign(Doctor, Doctor),
};

export default Mobile;
