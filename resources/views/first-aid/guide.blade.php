@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="h3 mb-0">First Aid Guides</h1>
                <p class="text-muted">Step-by-step first aid instructions for different accident types</p>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Select Accident Type</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-car-crash fa-3x text-danger mb-3"></i>
                                        <h5>Road Accident</h5>
                                        <p class="text-muted">First aid for vehicle accidents</p>
                                        <button class="btn btn-primary" onclick="showGuide('road_accident')">View Guide</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-fire fa-3x text-warning mb-3"></i>
                                        <h5>Burns</h5>
                                        <p class="text-muted">First aid for burn injuries</p>
                                        <button class="btn btn-primary" onclick="showGuide('burns')">View Guide</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-tint fa-3x text-danger mb-3"></i>
                                        <h5>Bleeding</h5>
                                        <p class="text-muted">First aid for bleeding wounds</p>
                                        <button class="btn btn-primary" onclick="showGuide('bleeding')">View Guide</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-bolt fa-3x text-warning mb-3"></i>
                                        <h5>Electric Shock</h5>
                                        <p class="text-muted">First aid for electrical injuries</p>
                                        <button class="btn btn-primary" onclick="showGuide('electric_shock')">View Guide</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-bone fa-3x text-info mb-3"></i>
                                        <h5>Fracture</h5>
                                        <p class="text-muted">First aid for broken bones</p>
                                        <button class="btn btn-primary" onclick="showGuide('fracture')">View Guide</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-swimming-pool fa-3x text-primary mb-3"></i>
                                        <h5>Drowning</h5>
                                        <p class="text-muted">First aid for drowning incidents</p>
                                        <button class="btn btn-primary" onclick="showGuide('drowning')">View Guide</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Guide Display Area -->
                <div id="guideDisplay" class="card mt-4" style="display: none;">
                    <div class="card-header">
                        <h5 class="card-title mb-0" id="guideTitle">First Aid Guide</h5>
                    </div>
                    <div class="card-body" id="guideContent">
                        <!-- Guide content will be loaded here -->
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const guides = {
            road_accident: {
                title: 'Road Accident First Aid',
                steps: [
                    'Ensure scene safety - turn off vehicle, check for hazards',
                    'Call emergency services immediately',
                    'Do not move injured person unless in immediate danger',
                    'Control bleeding with direct pressure',
                    'Keep injured person still and warm',
                    'Monitor breathing and consciousness',
                    'Do not remove helmet if present',
                    'Wait for professional medical help'
                ]
            },
            burns: {
                title: 'Burns First Aid',
                steps: [
                    'Remove person from heat source',
                    'Cool the burn with cool (not cold) running water for 10-15 minutes',
                    'Remove tight clothing or jewelry before swelling',
                    'Cover burn with sterile non-adhesive dressing',
                    'Do not break blisters',
                    'Do not apply creams, ointments, or ice',
                    'Elevate burned area if possible',
                    'Seek medical attention for severe burns'
                ]
            },
            bleeding: {
                title: 'Bleeding First Aid',
                steps: [
                    'Apply direct pressure to wound with clean cloth',
                    'Elevate injured area above heart level',
                    'Keep pressure until bleeding stops',
                    'Do not remove object if embedded',
                    'Clean wound with water if minor',
                    'Cover with sterile dressing',
                    'Seek medical help if bleeding is severe or doesn\'t stop'
                ]
            },
            electric_shock: {
                title: 'Electric Shock First Aid',
                steps: [
                    'Turn off power source if safe to do so',
                    'Do not touch person if still connected to power',
                    'Call emergency services immediately',
                    'Check for breathing and pulse',
                    'Start CPR if person is unresponsive',
                    'Treat for burns if visible',
                    'Keep person lying down and still',
                    'Monitor until medical help arrives'
                ]
            },
            fracture: {
                title: 'Fracture First Aid',
                steps: [
                    'Keep injured person still',
                    'Do not try to straighten broken bone',
                    'Immobilize the injured area with splint',
                    'Apply ice pack to reduce swelling',
                    'Elevate injured area if possible',
                    'Control bleeding if open fracture',
                    'Do not move person unless necessary',
                    'Seek immediate medical attention'
                ]
            },
            drowning: {
                title: 'Drowning First Aid',
                steps: [
                    'Remove person from water safely',
                    'Check for breathing and responsiveness',
                    'Call emergency services immediately',
                    'Start CPR if person is not breathing',
                    'Turn person on side if vomiting',
                    'Keep person warm',
                    'Do not attempt to drain water from lungs',
                    'Continue CPR until medical help arrives'
                ]
            }
        };

        function showGuide(type) {
            const guide = guides[type];
            if (!guide) return;

            document.getElementById('guideTitle').textContent = guide.title;
            const content = document.getElementById('guideContent');
            content.innerHTML = '<ol class="list-group list-group-numbered">' +
                guide.steps.map(step => 
                    `<li class="list-group-item">${step}</li>`
                ).join('') +
                '</ol>';
            
            document.getElementById('guideDisplay').style.display = 'block';
            document.getElementById('guideDisplay').scrollIntoView({ behavior: 'smooth' });
        }
    </script>
@endpush
