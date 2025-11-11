import AccessLogsController from './AccessLogsController';
import AccountingExportController from './AccountingExportController';
import ApiKeyManagementController from './ApiKeyManagementController';
import AppearanceSettingsController from './AppearanceSettingsController';
import ApplicationSettingsController from './ApplicationSettingsController';
import AppointmentController from './AppointmentController';
import DashboardController from './DashboardController';
import DataExportImportController from './DataExportImportController';
import DataRetentionController from './DataRetentionController';
import DeliveryRoomController from './DeliveryRoomController';
import DoctorController from './DoctorController';
import EmergencyController from './EmergencyController';
import ExternalPartnerManagementController from './ExternalPartnerManagementController';
import GdprController from './GdprController';
import HospitalizationController from './HospitalizationController';
import IntakeFormManagementController from './IntakeFormManagementController';
import InvoiceController from './InvoiceController';
import MedicalAIController from './MedicalAIController';
import MedicalCertificateController from './MedicalCertificateController';
import MedicalImageAnalysisController from './MedicalImageAnalysisController';
import MedicalInventoryController from './MedicalInventoryController';
import MedicalRecordController from './MedicalRecordController';
import NotificationPreferenceController from './NotificationPreferenceController';
import OperatingRoomController from './OperatingRoomController';
import PatientConsentsController from './PatientConsentsController';
import PatientController from './PatientController';
import PatientDocumentController from './PatientDocumentController';
import PatientHistoryController from './PatientHistoryController';
import PatientRegistrationQRController from './PatientRegistrationQRController';
import PaymentController from './PaymentController';
import PrescriptionController from './PrescriptionController';
import PrescriptionTemplateController from './PrescriptionTemplateController';
import PricingController from './PricingController';
import RecurringInvoiceController from './RecurringInvoiceController';
import SettingsController from './SettingsController';
import StaffAttendanceController from './StaffAttendanceController';
import StaffController from './StaffController';
import StaffLeaveController from './StaffLeaveController';
import StaffScheduleController from './StaffScheduleController';
import SupplierController from './SupplierController';
import TimeSlotController from './TimeSlotController';
import WaitingRoomController from './WaitingRoomController';

const Admin = {
    MedicalCertificateController: Object.assign(MedicalCertificateController, MedicalCertificateController),
    DashboardController: Object.assign(DashboardController, DashboardController),
    AppointmentController: Object.assign(AppointmentController, AppointmentController),
    PatientController: Object.assign(PatientController, PatientController),
    PatientDocumentController: Object.assign(PatientDocumentController, PatientDocumentController),
    DoctorController: Object.assign(DoctorController, DoctorController),
    StaffController: Object.assign(StaffController, StaffController),
    StaffScheduleController: Object.assign(StaffScheduleController, StaffScheduleController),
    StaffLeaveController: Object.assign(StaffLeaveController, StaffLeaveController),
    StaffAttendanceController: Object.assign(StaffAttendanceController, StaffAttendanceController),
    TimeSlotController: Object.assign(TimeSlotController, TimeSlotController),
    SettingsController: Object.assign(SettingsController, SettingsController),
    AppearanceSettingsController: Object.assign(AppearanceSettingsController, AppearanceSettingsController),
    ApplicationSettingsController: Object.assign(ApplicationSettingsController, ApplicationSettingsController),
    PricingController: Object.assign(PricingController, PricingController),
    DataExportImportController: Object.assign(DataExportImportController, DataExportImportController),
    MedicalRecordController: Object.assign(MedicalRecordController, MedicalRecordController),
    InvoiceController: Object.assign(InvoiceController, InvoiceController),
    RecurringInvoiceController: Object.assign(RecurringInvoiceController, RecurringInvoiceController),
    PrescriptionController: Object.assign(PrescriptionController, PrescriptionController),
    PatientHistoryController: Object.assign(PatientHistoryController, PatientHistoryController),
    PrescriptionTemplateController: Object.assign(PrescriptionTemplateController, PrescriptionTemplateController),
    AccessLogsController: Object.assign(AccessLogsController, AccessLogsController),
    PatientConsentsController: Object.assign(PatientConsentsController, PatientConsentsController),
    DataRetentionController: Object.assign(DataRetentionController, DataRetentionController),
    WaitingRoomController: Object.assign(WaitingRoomController, WaitingRoomController),
    MedicalInventoryController: Object.assign(MedicalInventoryController, MedicalInventoryController),
    SupplierController: Object.assign(SupplierController, SupplierController),
    ExternalPartnerManagementController: Object.assign(ExternalPartnerManagementController, ExternalPartnerManagementController),
    PaymentController: Object.assign(PaymentController, PaymentController),
    NotificationPreferenceController: Object.assign(NotificationPreferenceController, NotificationPreferenceController),
    GdprController: Object.assign(GdprController, GdprController),
    AccountingExportController: Object.assign(AccountingExportController, AccountingExportController),
    IntakeFormManagementController: Object.assign(IntakeFormManagementController, IntakeFormManagementController),
    HospitalizationController: Object.assign(HospitalizationController, HospitalizationController),
    OperatingRoomController: Object.assign(OperatingRoomController, OperatingRoomController),
    DeliveryRoomController: Object.assign(DeliveryRoomController, DeliveryRoomController),
    EmergencyController: Object.assign(EmergencyController, EmergencyController),
    PatientRegistrationQRController: Object.assign(PatientRegistrationQRController, PatientRegistrationQRController),
    MedicalAIController: Object.assign(MedicalAIController, MedicalAIController),
    MedicalImageAnalysisController: Object.assign(MedicalImageAnalysisController, MedicalImageAnalysisController),
    ApiKeyManagementController: Object.assign(ApiKeyManagementController, ApiKeyManagementController),
};

export default Admin;
