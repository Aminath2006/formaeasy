 @foreach ($coursAjoutes as $cours)
     <tr>

         <td>{{ $loop->iteration }}</td>

         <td>
             <li class="list-group-item">{{ ucfirst($cours->nom)}}</li>
         </td>

     </tr>
 @endforeach
