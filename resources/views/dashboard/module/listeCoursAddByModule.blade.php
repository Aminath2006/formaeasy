 @forelse ($coursAjoutes as $cours)
     <tr>

         <td>{{ $loop->iteration }}</td>

         <td>
             <li class="list-group-item">{{ ucfirst($cours->nom) }}</li>
         </td>

     </tr>
 @empty
     <tr>
         <td class="text-center" colspan="5">
             Aucun cours ajouté a ce module
         </td>
     </tr>
 @endforelse
