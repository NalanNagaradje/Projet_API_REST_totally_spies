<?php
class SpyService
{
    // ========== GET ==========
    public static function getAllSpies()
    {
        $url = API_BASE_URL . '/spies';
        $response = @file_get_contents($url);
        return $response ? json_decode($response, true) : [];
    }

    public static function getSpyById($id)
    {
        $url = API_BASE_URL . '/spies/' . $id;
        $response = @file_get_contents($url);
        return $response ? json_decode($response, true) : null;
    }

    public static function getAllMissions()
    {
        $url = API_BASE_URL . '/missions';
        $response = @file_get_contents($url);
        return $response ? json_decode($response, true) : [];
    }

    public static function getAllOrganisations()
    {
        $url = API_BASE_URL . '/organisations';
        $response = @file_get_contents($url);
        return $response ? json_decode($response, true) : [];
    }

    // ========== POST ==========
    public static function addSpy($name, $specialty, $code_name = null, $age = null, $organisation_id = 1, $gadget_name = null, $power_level = 5, $gadget_description = null)
    {
        $url = API_BASE_URL . '/spies';
        
        // Construction du gadget SEULEMENT si fourni
        $gadget = null;
        if ($gadget_name && !empty($gadget_name)) {
            $gadget = [
                'gadget_name' => $gadget_name,
                'power_level' => (int)$power_level,
                'description' => $gadget_description
            ];
        }
        // Si pas de gadget, on envoie null → pas de création dans spy_gadgets
        
        $data = json_encode([
            'name' => $name,
            'code_name' => $code_name ?? $name,
            'age' => $age ? (int)$age : null,
            'specialty' => $specialty,
            'organisation_id' => (int)$organisation_id,
            'gadget' => $gadget  // ← Plus de gadget par défaut !
        ]);
    
        $options = ['http' => ['header' => "Content-Type: application/json\r\n", 'method' => 'POST', 'content' => $data]];
        $context = stream_context_create($options);
        $response = file_get_contents($url, false, $context);
        return $response ? json_decode($response, true) : null;
    }

    public static function addMission($title, $villain = null, $danger_level = 5, $location = null, $date = null)
    {
        $url = API_BASE_URL . '/missions';
        $data = ['title' => $title];
        if ($villain) $data['villain'] = $villain;
        if ($danger_level) $data['danger_level'] = (int)$danger_level;
        if ($location) $data['location'] = $location;
        if ($date) $data['date'] = $date;
        
        $options = [
            'http' => [
                'header' => "Content-Type: application/json\r\n",
                'method' => 'POST',
                'content' => json_encode($data)
            ]
        ];
       
        $context = stream_context_create($options);
        $response = file_get_contents($url, false, $context);
        return $response ? json_decode($response, true) : null;
    }

        // ========== POST (Ajouter organisation) ==========
    public static function addOrganisation($name, $acronym = null, $headquarters = null)
    {
        $url = API_BASE_URL . '/organisations';
        $data = json_encode([
            'name' => $name,
            'acronym' => $acronym,
            'headquarters' => $headquarters
        ]);
        
        $options = ['http' => ['header' => "Content-Type: application/json\r\n", 'method' => 'POST', 'content' => $data]];
        $context = stream_context_create($options);
        $response = file_get_contents($url, false, $context);
        return $response ? json_decode($response, true) : null;
    }

    public static function assignSpyToMission($spy_id, $mission_id)
    {
        $url = API_BASE_URL . '/missions/' . $mission_id . '/spies/' . $spy_id;
       
        $options = [
            'http' => [
                'header' => "Content-Type: application/json\r\n",
                'method' => 'POST'
            ]
        ];
       
        $context = stream_context_create($options);
        $response = file_get_contents($url, false, $context);
        return $response ? json_decode($response, true) : null;
    }

    public static function removeSpyFromMission($spy_id, $mission_id)
    {
        $url = API_BASE_URL . '/missions/' . $mission_id . '/spies/' . $spy_id;
       
        $options = [
            'http' => [
                'method' => 'DELETE'
            ]
        ];
       
        $context = stream_context_create($options);
        $response = file_get_contents($url, false, $context);
        return $response ? json_decode($response, true) : null;
    }

    // ========== PUT ==========
public static function updateSpy($id, $name = null, $age = null, $specialty = null, $code_name = null)
{
    $url = API_BASE_URL . '/spies/' . $id;
    $data = [];
    if ($name !== null) $data['name'] = $name;
    if ($age !== null) $data['age'] = (int)$age;
    if ($specialty !== null) $data['specialty'] = $specialty;
    if ($code_name !== null) $data['code_name'] = $code_name;
    
    if (empty($data)) return null;
   
    $options = [
        'http' => [
            'header' => "Content-Type: application/json\r\n",
            'method' => 'PUT',
            'content' => json_encode($data)
        ]
    ];
   
    $context = stream_context_create($options);
    $response = file_get_contents($url, false, $context);
    return $response ? json_decode($response, true) : null;
}

    // ========== DELETE ==========
    public static function deleteSpy($id)
    {
        $url = API_BASE_URL . '/spies/' . $id;
        $options = ['http' => ['method' => 'DELETE']];
        $context = stream_context_create($options);
        $response = file_get_contents($url, false, $context);
        return $response ? json_decode($response, true) : null;
    }

    public static function deleteMission($id)
    {
        $url = API_BASE_URL . '/missions/' . $id;
        $options = ['http' => ['method' => 'DELETE']];
        $context = stream_context_create($options);
        $response = file_get_contents($url, false, $context);
        return $response ? json_decode($response, true) : null;
    }
}
?>