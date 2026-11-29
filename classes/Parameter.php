<?php

class Parameter
{

    ### Parameter variables

    public $id;
    public $name;
    public $shortCode;
    public $description;
    public $measurementUnit;
    public $active;
    public $minimum;
    public $maximum;
    public $createdAt;
    public $updatedAt;


    ### Create new parameter
    public static function createParameter($db, $name, $shortCode, $description, $measurementUnit, $active, $minimum, $maximum)
    {

        return $db->query('INSERT INTO parameters (name, short_code, description, measurement_unit, active, minimum, maximum) VALUES( :name, :shortCode, :description, :measurementUnit, :active, :minimum, :maximum)', [
            'name' => $name,
            'shortCode' => $shortCode,
            'description' => $description,
            'measurementUnit' => $measurementUnit,
            'active' => $active,
            'minimum' => $minimum,
            'maximum' => $maximum
        ]);
    }

    ### Edit parameter
    public static function editParameter($db, $name, $shortCode, $description, $measurementUnit, $active, $minimum, $maximum, $id)
    {

        return $db->query('UPDATE parameters SET name = :name, short_code = :shortCode, description = :description, measurement_unit = :measurementUnit, active = :active, minimum = :minimum, maximum = :maximum WHERE id = :id', [
            'name' => $name,
            'shortCode' => $shortCode,
            'description' => $description,
            'measurementUnit' => $measurementUnit,
            'active' => $active,
            'minimum' => $minimum,
            'maximum' => $maximum,
            'id' => $id
        ]);
    }

    ### Fetch all parameters

    public function getAllarameters($db)
    {
        $parameters = $db->query('SELECT * from parameters')->get();

        return $parameters;
    }

    ### Fetch one parameter

    public function getParameter($db, $id)
    {
        ### Since we only search for one type of argument, we can inline variable like this
        $parameter = $db->query("SELECT * from parameters WHERE id = {$id}")->findOrFail();

        $this->id = $parameter['id'];
        $this->name = $parameter['name'];
        $this->shortCode = $parameter['short_code'];
        $this->description = $parameter['description'];
        $this->measurementUnit = $parameter['measurement_unit'];
        $this->active = $parameter['active'];
        $this->minimum = $parameter['minimum'];
        $this->maximum = $parameter['maximum'];
        $this->createdAt = $parameter['created_at'];
        $this->updatedAt = $parameter['updated_at'];
    }


    ### Filter parameters

    public static function filterParameters($db, $params)
    {

        $sql = "SELECT * from parameters WHERE 1=1";

        if (!empty($params['q'])) {

            $sql = $sql . " AND (name LIKE :q OR short_code LIKE :q)";
            $q = trim($params['q']);
            $params['q'] = "%{$q}%";
        } else {
            unset($params['q']);
        }

        if (!empty($params['measurement_unit']) && !($params['measurement_unit'] == 'all')) {

            $sql = $sql . ' AND measurement_unit = :measurement_unit';

            $measurementUnit = $params['measurement_unit'];
            $params['measurement_unit'] = $measurementUnit;
        } else {
            unset($params['measurement_unit']);
        }

        if (isset($params['active']) && !($params['active'] == 'all')) {

            $sql = $sql . ' AND active = :active';
            $params['active'] = (int) $params['active'];
        } else {

            unset($params['active']);
        }

        $parameters = $db->query($sql, $params);

        return $parameters;
    }

    ### Bulk Edit Activity

    public static function bulkParameterEdit($db, $params)
    {

        if ($params['active'] === 1) {

            $isActive = 0;

            return $db->query(
                'UPDATE parameters SET active = :active WHERE id = :id',
                [
                    'active' => $isActive,
                    'id' => $params['id']
                ]
            );
        } elseif ($params['active'] === 0) {

            $isActive = 1;

            return $db->query(
                'UPDATE parameters SET active = :active WHERE id = :id',
                [
                    'active' => $isActive,
                    'id' => $params['id']
                ]
            );
        }
    }
}
