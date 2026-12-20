<?php  use App\Http\Controllers\Auth\AuthenticatedSessionController; 
use App\Http\Controllers\Auth\ConfirmablePasswordController; 
use App\Http\Controllers\Auth\EmailVerificationNotificationController; 
use App\Http\Controllers\Auth\EmailVerificationPromptController; 
use App\Http\Controllers\Auth\NewPasswordController; 


use App\Http\Controllers\Auth\PasswordController; 
use App\Http\Controllers\Auth\PasswordResetLinkController; 
use App\Http\Controllers\Auth\RegisteredUserController; 
use App\Http\Controllers\Auth\VerifyEmailController; 
use Illuminate\Support\Facades\Route;   

// ========================================== // AUTHENTIFICATION : VISITEURS NON CONNECTÉS // ========================================== 
 Route::middleware('guest')->group(function () {     
     // Inscription publique : désactivée par défaut.     
     if (config('app.allow_registration', false)) {         
         Route::get('register', [RegisteredUserController::class, 'create'])     
                 ->name('register');         
                  Route::post('register', [RegisteredUserController::class, 'store']);     }  

                      // Affiche le formulaire de connexion.     
                      Route::get('login', [AuthenticatedSessionController::class, 'create'])         ->name('login');

                         // Traite les informations de connexion.     
                         Route::post('login', [AuthenticatedSessionController::class, 'store']);      
                         // Affiche le formulaire de récupération du mot de passe.     
                         Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])         ->name('password.request');   
                            // Envoie le lien de réinitialisation.   
                              Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])         ->name('password.email');     
                               // Affiche le formulaire de nouveau mot de passe.    
                                Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])         ->name('password.reset');  
                                    // Enregistre le nouveau mot de passe.     
                                    Route::post('reset-password', [NewPasswordController::class, 'store'])   ->name('password.store'); });  

                                    
                                     // ========================================== // AUTHENTIFICATION : UTILISATEUR CONNECTÉ // ========================================== 
                                      Route::middleware('auth')->group(function () {      
                                        // Affiche la page de vérification de l'adresse e-mail.   
                                          Route::get('verify-email', EmailVerificationPromptController::class)   ->name('verification.notice');      
                                          // Vérifie l'adresse e-mail.     
                                          Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)  ->middleware(['signed', 'throttle:6,1'])   ->name('verification.verify');    
                                            // Renvoie un e-mail de vérification.     
                                            Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store']) ->middleware('throttle:6,1') ->name('verification.send');      
                                            // Affiche la confirmation du mot de passe.     
                                            Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])->name('password.confirm');      
                                            // Traite la confirmation du mot de passe.     
                                            Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);      
                                            // Permet de modifier le mot de passe.     
                                            Route::put('password', [PasswordController::class, 'update']) ->name('password.update');     
                                             // Permet à l'utilisateur de se déconnecter.     
                                             Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])  ->name('logout'); });
