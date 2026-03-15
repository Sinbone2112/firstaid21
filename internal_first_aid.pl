% ============================================================================
% First Aid Expert System - Prolog Knowledge Base
% ============================================================================
% This expert system provides symptom-based diagnosis and first aid advice
% for various medical conditions and emergencies.
% ============================================================================

% ----------------------------------------------------------------------------
% SYMPTOMS (30+ symptoms)
% ----------------------------------------------------------------------------
symptom(fever).
symptom(headache).
symptom(cough).
symptom(sore_throat).
symptom(runny_nose).
symptom(body_aches).
symptom(nausea).
symptom(vomiting).
symptom(diarrhea).
symptom(fatigue).
symptom(dizziness).
symptom(shortness_of_breath).
symptom(chest_pain).
symptom(rapid_heartbeat).
symptom(severe_bleeding).
symptom(unconscious).
symptom(burn_pain).
symptom(redness).
symptom(swelling).
symptom(bruising).
symptom(joint_pain).
symptom(stiff_neck).
symptom(abdominal_pain).
symptom(difficulty_swallowing).
symptom(rashes).
symptom(itching).
symptom(chills).
symptom(sweating).
symptom(confusion).
symptom(seizure).
symptom(back_pain).
symptom(eye_pain).
symptom(ear_pain).
symptom(nosebleed).
symptom(toothache).
symptom(sneezing).
symptom(mild_fever).
symptom(severe_pain).
symptom(difficulty_moving).
symptom(deformity).
symptom(inability_to_move).
symptom(deep_cut).
symptom(pain).
symptom(severe_headache).
symptom(loss_of_appetite).
symptom(sensitivity_to_light).
symptom(sensitivity_to_sound).
symptom(blisters).

% ----------------------------------------------------------------------------
% DISEASES/CONDITIONS (15+ conditions)
% ----------------------------------------------------------------------------
disease(flu).
disease(common_cold).
disease(migraine).
disease(bronchitis).
disease(pneumonia).
disease(heart_attack).
disease(anaphylaxis).
disease(heat_stroke).
disease(food_poisoning).
disease(burn).
disease(sprain).
disease(fracture).
disease(concussion).
disease(severe_allergic_reaction).
disease(appendicitis).
disease(hypertension_crisis).
disease(severe_wound).

% ----------------------------------------------------------------------------
% DISEASE-SYMPTOM RELATIONSHIPS
% ----------------------------------------------------------------------------

% Flu
has_symptom(flu, fever).
has_symptom(flu, headache).
has_symptom(flu, body_aches).
has_symptom(flu, fatigue).
has_symptom(flu, cough).
has_symptom(flu, sore_throat).
has_symptom(flu, chills).
has_symptom(flu, runny_nose).

% Common Cold
has_symptom(common_cold, runny_nose).
has_symptom(common_cold, cough).
has_symptom(common_cold, sore_throat).
has_symptom(common_cold, sneezing).
has_symptom(common_cold, mild_fever).

% Migraine
has_symptom(migraine, headache).
has_symptom(migraine, nausea).
has_symptom(migraine, dizziness).
has_symptom(migraine, sensitivity_to_light).
has_symptom(migraine, sensitivity_to_sound).

% Bronchitis
has_symptom(bronchitis, cough).
has_symptom(bronchitis, shortness_of_breath).
has_symptom(bronchitis, fatigue).
has_symptom(bronchitis, chest_pain).
has_symptom(bronchitis, fever).

% Pneumonia
has_symptom(pneumonia, fever).
has_symptom(pneumonia, cough).
has_symptom(pneumonia, shortness_of_breath).
has_symptom(pneumonia, chest_pain).
has_symptom(pneumonia, fatigue).
has_symptom(pneumonia, chills).

% Heart Attack (EMERGENCY)
has_symptom(heart_attack, chest_pain).
has_symptom(heart_attack, shortness_of_breath).
has_symptom(heart_attack, rapid_heartbeat).
has_symptom(heart_attack, dizziness).
has_symptom(heart_attack, nausea).
has_symptom(heart_attack, sweating).

% Anaphylaxis (EMERGENCY)
has_symptom(anaphylaxis, difficulty_swallowing).
has_symptom(anaphylaxis, shortness_of_breath).
has_symptom(anaphylaxis, rashes).
has_symptom(anaphylaxis, swelling).
has_symptom(anaphylaxis, rapid_heartbeat).
has_symptom(anaphylaxis, dizziness).

% Heat Stroke (EMERGENCY)
has_symptom(heat_stroke, fever).
has_symptom(heat_stroke, confusion).
has_symptom(heat_stroke, dizziness).
has_symptom(heat_stroke, sweating).
has_symptom(heat_stroke, rapid_heartbeat).
has_symptom(heat_stroke, unconscious).

% Food Poisoning
has_symptom(food_poisoning, nausea).
has_symptom(food_poisoning, vomiting).
has_symptom(food_poisoning, diarrhea).
has_symptom(food_poisoning, abdominal_pain).
has_symptom(food_poisoning, fever).
has_symptom(food_poisoning, fatigue).

% Burn
has_symptom(burn, burn_pain).
has_symptom(burn, redness).
has_symptom(burn, swelling).
has_symptom(burn, blisters).

% Sprain
has_symptom(sprain, joint_pain).
has_symptom(sprain, swelling).
has_symptom(sprain, bruising).
has_symptom(sprain, difficulty_moving).

% Fracture
has_symptom(fracture, severe_pain).
has_symptom(fracture, swelling).
has_symptom(fracture, bruising).
has_symptom(fracture, deformity).
has_symptom(fracture, inability_to_move).

% Concussion
has_symptom(concussion, headache).
has_symptom(concussion, dizziness).
has_symptom(concussion, confusion).
has_symptom(concussion, nausea).
has_symptom(concussion, unconscious).

% Severe Allergic Reaction
has_symptom(severe_allergic_reaction, rashes).
has_symptom(severe_allergic_reaction, itching).
has_symptom(severe_allergic_reaction, swelling).
has_symptom(severe_allergic_reaction, difficulty_swallowing).
has_symptom(severe_allergic_reaction, shortness_of_breath).

% Appendicitis
has_symptom(appendicitis, abdominal_pain).
has_symptom(appendicitis, nausea).
has_symptom(appendicitis, vomiting).
has_symptom(appendicitis, fever).
has_symptom(appendicitis, loss_of_appetite).

% Hypertension Crisis
has_symptom(hypertension_crisis, severe_headache).
has_symptom(hypertension_crisis, chest_pain).
has_symptom(hypertension_crisis, rapid_heartbeat).
has_symptom(hypertension_crisis, dizziness).
has_symptom(hypertension_crisis, confusion).

% Severe Wound (EMERGENCY)
has_symptom(severe_wound, severe_bleeding).
has_symptom(severe_wound, deep_cut).
has_symptom(severe_wound, pain).

% ----------------------------------------------------------------------------
% DIAGNOSIS RULES
% ----------------------------------------------------------------------------
% diagnose(Symptoms, Disease) - Matches symptoms to diseases
% A disease is diagnosed if at least 2 of its symptoms are present
% The system prefers diseases with more matching symptoms

diagnose(Symptoms, Disease) :-
    disease(Disease),
    findall(Symptom, has_symptom(Disease, Symptom), DiseaseSymptoms),
    count_matching_symptoms(Symptoms, DiseaseSymptoms, Count),
    Count >= 2.

% Better match: prefer diseases with more matching symptoms
diagnose_best(Symptoms, Disease) :-
    findall(
        Count-D,
        (
            disease(D),
            findall(Symptom, has_symptom(D, Symptom), DiseaseSymptoms),
            count_matching_symptoms(Symptoms, DiseaseSymptoms, Count),
            Count >= 2
        ),
        Matches
    ),
    Matches \= [],
    % Sort by count descending (higher count first) and get the first (best match)
    keysort(Matches, SortedMatches),
    reverse(SortedMatches, DescendingMatches),
    DescendingMatches = [_Count-Disease | _].

% Helper predicate to count matching symptoms
count_matching_symptoms([], _, 0).
count_matching_symptoms([Symptom|Rest], DiseaseSymptoms, Count) :-
    (member(Symptom, DiseaseSymptoms) ->
        count_matching_symptoms(Rest, DiseaseSymptoms, RestCount),
        Count is RestCount + 1
    ;
        count_matching_symptoms(Rest, DiseaseSymptoms, Count)
    ).

% ----------------------------------------------------------------------------
% FIRST AID ADVICE RULES
% ----------------------------------------------------------------------------

% Flu
advice(_, flu, rest).
advice(_, flu, drink_fluids).
advice(_, flu, take_paracetamol).
advice(_, flu, stay_warm).
advice(_, flu, get_plenty_of_sleep).

% Common Cold
advice(_, common_cold, rest).
advice(_, common_cold, drink_fluids).
advice(_, common_cold, use_saline_nasal_spray).
advice(_, common_cold, gargle_with_salt_water).
advice(_, common_cold, take_over_the_counter_cold_medicine).

% Migraine
advice(_, migraine, rest_in_dark_quiet_room).
advice(_, migraine, apply_cold_compress).
advice(_, migraine, take_pain_reliever).
advice(_, migraine, stay_hydrated).
advice(_, migraine, avoid_triggers).

% Bronchitis
advice(_, bronchitis, rest).
advice(_, bronchitis, drink_warm_fluids).
advice(_, bronchitis, use_humidifier).
advice(_, bronchitis, avoid_smoke).
advice(_, bronchitis, take_cough_suppressant_if_needed).

% Pneumonia
advice(_, pneumonia, rest).
advice(_, pneumonia, drink_fluids).
advice(_, pneumonia, take_antibiotics_as_prescribed).
advice(_, pneumonia, use_humidifier).
advice(_, pneumonia, seek_medical_attention).

% Heart Attack (EMERGENCY)
advice(_, heart_attack, call_emergency_immediately).
advice(_, heart_attack, stay_calm).
advice(_, heart_attack, sit_or_lie_down).
advice(_, heart_attack, take_aspirin_if_available).
advice(_, heart_attack, do_not_drive_yourself).

% Anaphylaxis (EMERGENCY)
advice(_, anaphylaxis, call_emergency_immediately).
advice(_, anaphylaxis, use_epinephrine_if_available).
advice(_, anaphylaxis, lie_down_with_legs_elevated).
advice(_, anaphylaxis, remove_allergen_if_possible).
advice(_, anaphylaxis, monitor_breathing).

% Heat Stroke (EMERGENCY)
advice(_, heat_stroke, call_emergency_immediately).
advice(_, heat_stroke, move_to_cool_area).
advice(_, heat_stroke, remove_excess_clothing).
advice(_, heat_stroke, apply_cool_water_or_ice_packs).
advice(_, heat_stroke, fan_the_person).
advice(_, heat_stroke, do_not_give_fluids_if_unconscious).

% Food Poisoning
advice(_, food_poisoning, rest).
advice(_, food_poisoning, stay_hydrated).
advice(_, food_poisoning, avoid_solid_foods_initially).
advice(_, food_poisoning, eat_bland_foods_when_ready).
advice(_, food_poisoning, seek_medical_help_if_severe).

% Burn
advice(_, burn, cool_burn_with_cool_water).
advice(_, burn, cover_with_sterile_dressing).
advice(_, burn, do_not_apply_ice).
advice(_, burn, do_not_pop_blisters).
advice(_, burn, take_pain_reliever).
advice(_, burn, seek_medical_help_for_severe_burns).

% Sprain
advice(_, sprain, rest_injured_area).
advice(_, sprain, apply_ice).
advice(_, sprain, compress_with_bandage).
advice(_, sprain, elevate_injured_area).
advice(_, sprain, take_pain_reliever).

% Fracture
advice(_, fracture, immobilize_injured_area).
advice(_, fracture, apply_ice).
advice(_, fracture, do_not_try_to_realign_bone).
advice(_, fracture, seek_immediate_medical_attention).
advice(_, fracture, keep_person_still).

% Concussion
advice(_, concussion, rest).
advice(_, concussion, avoid_physical_activity).
advice(_, concussion, avoid_screens).
advice(_, concussion, monitor_symptoms).
advice(_, concussion, seek_medical_attention).
advice(_, concussion, do_not_drive).

% Severe Allergic Reaction
advice(_, severe_allergic_reaction, call_emergency_if_severe).
advice(_, severe_allergic_reaction, use_antihistamine).
advice(_, severe_allergic_reaction, remove_allergen).
advice(_, severe_allergic_reaction, apply_cold_compress).
advice(_, severe_allergic_reaction, monitor_breathing).

% Appendicitis
advice(_, appendicitis, seek_immediate_medical_attention).
advice(_, appendicitis, do_not_eat_or_drink).
advice(_, appendicitis, do_not_take_laxatives).
advice(_, appendicitis, rest).
advice(_, appendicitis, apply_ice_pack_if_helpful).

% Hypertension Crisis
advice(_, hypertension_crisis, call_emergency_immediately).
advice(_, hypertension_crisis, stay_calm).
advice(_, hypertension_crisis, sit_or_lie_down).
advice(_, hypertension_crisis, take_prescribed_medication).
advice(_, hypertension_crisis, monitor_blood_pressure_if_available).

% Severe Wound (EMERGENCY)
advice(_, severe_wound, call_emergency_immediately).
advice(_, severe_wound, apply_direct_pressure).
advice(_, severe_wound, elevate_injured_area).
advice(_, severe_wound, do_not_remove_embedded_objects).
advice(_, severe_wound, keep_person_calm).
advice(_, severe_wound, cover_with_clean_dressing).

% ----------------------------------------------------------------------------
% EMERGENCY DETECTION
% ----------------------------------------------------------------------------
% Check if symptoms indicate an emergency situation

is_emergency(Symptoms) :-
    member(chest_pain, Symptoms),
    member(shortness_of_breath, Symptoms).

is_emergency(Symptoms) :-
    member(severe_bleeding, Symptoms).

is_emergency(Symptoms) :-
    member(unconscious, Symptoms).

is_emergency(Symptoms) :-
    member(difficulty_swallowing, Symptoms),
    member(shortness_of_breath, Symptoms).

is_emergency(Symptoms) :-
    member(confusion, Symptoms),
    member(fever, Symptoms),
    member(unconscious, Symptoms).

% ----------------------------------------------------------------------------
% MAIN QUERY PREDICATES FOR API
% ----------------------------------------------------------------------------

% Query: get_diagnosis_and_advice(Symptoms, Disease, FirstAidList, IsEmergency)
get_diagnosis_and_advice(Symptoms, Disease, FirstAidList, IsEmergency) :-
    % Check for emergency first
    (is_emergency(Symptoms) -> IsEmergency = true; IsEmergency = false),
    % Try to diagnose using best match (prefers diseases with more matching symptoms)
    (diagnose_best(Symptoms, Disease) ->
        findall(Advice, advice(Symptoms, Disease, Advice), FirstAidList)
    ;
        % Fallback to simple diagnose if best match fails
        (diagnose(Symptoms, Disease) ->
            findall(Advice, advice(Symptoms, Disease, Advice), FirstAidList)
        ;
            Disease = unknown,
            FirstAidList = [seek_medical_attention, monitor_symptoms]
        )
    ).

% Fallback for unknown conditions
get_diagnosis_and_advice(Symptoms, unknown, [seek_medical_attention, monitor_symptoms, rest], false) :-
    \+ diagnose(Symptoms, _).

% Helper predicate to format output for JSON parsing
% This writes the result in a format that can be easily parsed
write_result(Symptoms) :-
    get_diagnosis_and_advice(Symptoms, Disease, FirstAidList, IsEmergency),
    write('Disease='), write(Disease), nl,
    write('IsEmergency='), write(IsEmergency), nl,
    write('FirstAidList='), write(FirstAidList), nl.
