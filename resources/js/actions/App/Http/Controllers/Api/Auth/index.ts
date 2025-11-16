import AuthenticatedSessionController from './AuthenticatedSessionController'
import NewPasswordController from './NewPasswordController'
import RegisteredUserController from './RegisteredUserController'
import VerifyEmailController from './VerifyEmailController'
import Appointment from './Appointment'
import EmailVerificationPromptController from './EmailVerificationPromptController'
import EmailVerificationNotificationController from './EmailVerificationNotificationController'
import ConfirmablePasswordController from './ConfirmablePasswordController'

const Auth = {
    AuthenticatedSessionController: Object.assign(AuthenticatedSessionController, AuthenticatedSessionController),
    NewPasswordController: Object.assign(NewPasswordController, NewPasswordController),
    RegisteredUserController: Object.assign(RegisteredUserController, RegisteredUserController),
    VerifyEmailController: Object.assign(VerifyEmailController, VerifyEmailController),
    Appointment: Object.assign(Appointment, Appointment),
    EmailVerificationPromptController: Object.assign(EmailVerificationPromptController, EmailVerificationPromptController),
    EmailVerificationNotificationController: Object.assign(EmailVerificationNotificationController, EmailVerificationNotificationController),
    ConfirmablePasswordController: Object.assign(ConfirmablePasswordController, ConfirmablePasswordController),
}

export default Auth