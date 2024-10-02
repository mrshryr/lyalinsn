<?php

namespace App\Helpers;

use Kreait\Firebase\Factory;
use Kreait\Firebase\Database;

class FirebaseHelper
{
    protected $database;

    public function __construct()
    {
        // Initialize the Firebase Factory and create a Database instance
        $this->database = (new Factory)
            ->withServiceAccount(base_path('/messages-f341a-firebase-adminsdk-yzmuq-4f4b03f016.json'))
            ->withDatabaseUri('https://messages-f341a-default-rtdb.asia-southeast1.firebasedatabase.app/')
            ->createDatabase();
    }

    /**
     * Get the Firebase Database instance.
     *
     * @return \Kreait\Firebase\Database
     */
    public function getDatabase(): Database
    {
        return $this->database;
    }

    /**
     * Get a reference to a specific path in the Firebase database.
     *
     * @param string $path
     * @return \Kreait\Firebase\Database\Reference
     */
    public function getReference(string $path)
    {
        return $this->database->getReference($path);
    }

    /**
     * Push data to a specified path in the Firebase database.
     *
     * @param string $path
     * @param array $data
     * @return \Kreait\Firebase\Database\Reference
     */
    public function pushToPath(string $path, array $data)
    {
        return $this->getReference($path)->push($data);
    }

    /**
     * Retrieve messages from a specified path in the Firebase database.
     *
     * @param string $path
     * @return array
     */
    public function getMessagesFromPath(string $path): array
    {
        $snapshot = $this->getReference($path)->orderByChild('timestamp')->getSnapshot();

        // Return an empty array if no messages exist
        return $snapshot->exists() ? array_values($snapshot->getValue()) : [];
    }
}