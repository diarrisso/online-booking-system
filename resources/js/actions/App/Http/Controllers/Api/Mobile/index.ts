import AppointmentController from './AppointmentController';
import AuthController from './AuthController';
import DocumentController from './DocumentController';
import FamilyMemberController from './FamilyMemberController';
import MessageController from './MessageController';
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
};

export default Mobile;
